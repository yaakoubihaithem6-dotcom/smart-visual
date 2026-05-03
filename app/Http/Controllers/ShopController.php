<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class ShopController extends Controller
{
    private function requestUsesLoopbackHost(Request $request): bool
    {
        $host = strtolower($request->getHost());

        if (in_array($host, ['127.0.0.1', 'localhost', '::1'], true)) {
            return true;
        }

        return str_starts_with($host, '127.');
    }

    private function isPrivateLanIPv4(string $ip): bool
    {
        if (! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return false;
        }

        return (bool) preg_match(
            '/^(10\.\d{1,3}\.\d{1,3}\.\d{1,3}|192\.168\.\d{1,3}\.\d{1,3}|172\.(1[6-9]|2\d|3[01])\.\d{1,3}\.\d{1,3})$/',
            $ip
        );
    }

    /**
     * Certaines IPv4 « privées » viennent d’adaptateurs virtuels (Hyper-V, VM) : injoignables depuis le téléphone sur le Wi‑Fi.
     */
    private function isLikelyUnreachableVirtualAdapterIp(string $ip): bool
    {
        // Hyper-V / NAT invité, WSL (vEthernet) — souvent injoignables depuis le téléphone sur le Wi‑Fi
        if (preg_match('/^192\.168\.211\./', $ip) || preg_match('/^192\.168\.176\./', $ip)) {
            return true;
        }

        return false;
    }

    private function isLikelyVirtualNetworkAdapterLabel(string $label): bool
    {
        return (bool) preg_match(
            '/virtual|hyper-?v|\bwsl\b|vmware|virtualbox|vethernet|loopback|bluetooth|mobile|teredo|isatap|6to4|tunneling/i',
            $label
        );
    }

    private function lanCandidatePriority(string $ip): int
    {
        if (preg_match('/^192\.168\.(0|1)\.\d{1,3}$/', $ip)) {
            return 0;
        }
        if (preg_match('/^192\.168\.\d{1,3}\.\d{1,3}$/', $ip)) {
            return 1;
        }
        if (preg_match('/^10\.\d{1,3}\.\d{1,3}\.\d{1,3}$/', $ip)) {
            return 2;
        }
        if (preg_match('/^172\.(1[6-9]|2\d|3[01])\.\d{1,3}\.\d{1,3}$/', $ip)) {
            return 3;
        }

        return 10;
    }

    /**
     * IPv4 par carte (Windows ipconfig) : préfère Wi‑Fi, puis Ethernet, évite libellés virtuels / WSL.
     */
    private function guessLanIpv4WindowsFromIpconfig(): ?string
    {
        if (PHP_OS_FAMILY !== 'Windows') {
            return null;
        }

        $raw = @shell_exec('ipconfig');
        if (! is_string($raw) || $raw === '') {
            return null;
        }

        $lines = preg_split('/\r?\n/', $raw);
        $currentAdapter = '';
        $wifi = [];
        $ether = [];
        $other = [];
        $virtualOnly = [];

        foreach ($lines as $line) {
            $trim = trim($line);
            if ($trim === '') {
                continue;
            }
            if (preg_match('/^(.+adapter[^:]*):/iu', $trim, $am)) {
                $currentAdapter = $am[1];
                continue;
            }
            if (! preg_match('/IPv4[^:]*:\s*(\d+\.\d+\.\d+\.\d+)/i', $trim, $im)) {
                continue;
            }
            $ip = $im[1];
            if (! $this->isPrivateLanIPv4($ip) || str_starts_with($ip, '169.254.')) {
                continue;
            }
            if ($this->isLikelyUnreachableVirtualAdapterIp($ip)) {
                continue;
            }
            $isVirtLabel = $this->isLikelyVirtualNetworkAdapterLabel($currentAdapter);
            if ($isVirtLabel) {
                $virtualOnly[] = $ip;
                continue;
            }
            if (preg_match('/wi-?fi|wireless|wlan/iu', $currentAdapter)) {
                $wifi[] = $ip;
            } elseif (preg_match('/ethernet|gigabit|gbe/i', $currentAdapter)) {
                $ether[] = $ip;
            } else {
                $other[] = $ip;
            }
        }

        $pick = function (array $ips): ?string {
            $ips = array_values(array_unique($ips));
            if ($ips === []) {
                return null;
            }
            usort($ips, fn ($a, $b) => $this->lanCandidatePriority($a) <=> $this->lanCandidatePriority($b));

            return $ips[0];
        };

        return $pick($wifi)
            ?? $pick($ether)
            ?? $pick($other)
            ?? $pick($virtualOnly);
    }

    private function guessLanIpv4Linux(): ?string
    {
        if (PHP_OS_FAMILY === 'Windows') {
            return null;
        }

        $raw = @shell_exec('hostname -I 2>/dev/null');
        if (! is_string($raw)) {
            return null;
        }

        $parts = preg_split('/\s+/', trim($raw));
        if (! is_array($parts)) {
            return null;
        }

        $candidates = [];
        foreach ($parts as $ip) {
            if ($ip === '') {
                continue;
            }
            if (! $this->isPrivateLanIPv4($ip)) {
                continue;
            }
            if (str_starts_with($ip, '169.254.')) {
                continue;
            }
            if ($this->isLikelyUnreachableVirtualAdapterIp($ip)) {
                continue;
            }
            $candidates[] = $ip;
        }

        if ($candidates === []) {
            return null;
        }

        usort($candidates, fn ($a, $b) => $this->lanCandidatePriority($a) <=> $this->lanCandidatePriority($b));

        return $candidates[0];
    }

    /** Repli : résolution du hostname (peut renvoyer une IP VM — filtrée). */
    private function guessLanIPv4FromHostname(): ?string
    {
        $hostname = gethostname();
        if ($hostname === false || $hostname === '') {
            return null;
        }

        $resolved = @gethostbyname($hostname);
        if (! is_string($resolved) || $resolved === '' || $resolved === $hostname) {
            return null;
        }

        if (! $this->isPrivateLanIPv4($resolved)) {
            return null;
        }

        if ($this->isLikelyUnreachableVirtualAdapterIp($resolved)) {
            return null;
        }

        return $resolved;
    }

    private function guessLanIpv4Best(): ?string
    {
        return $this->guessLanIpv4WindowsFromIpconfig()
            ?? $this->guessLanIpv4Linux()
            ?? $this->guessLanIPv4FromHostname();
    }

    /**
     * Base d’URL pour QR / liens courts : origine de la visite ; sur localhost, APP_QR_BASE_URL
     * si défini, sinon IP LAN auto-détectée + même port que la requête (ex. :8000 comme en barre d’adresse).
     */
    private function qrBaseForRequest(Request $request): string
    {
        if (! $this->requestUsesLoopbackHost($request)) {
            return rtrim($request->root(), '/');
        }

        $configured = trim((string) config('app.qr_base_url', ''));
        if ($configured !== '') {
            return rtrim($configured, '/');
        }

        $lanIp = $this->guessLanIpv4Best();
        if ($lanIp !== null) {
            $scheme = $request->getScheme();
            $port = $request->getPort();
            $portSuffix = in_array((int) $port, [80, 443], true) ? '' : ':'.$port;

            return $scheme.'://'.$lanIp.$portSuffix;
        }

        return rtrim($request->root(), '/');
    }

    private function absoluteUrlForClient(Request $request, string $routeName, mixed $parameters = []): string
    {
        $relative = route($routeName, $parameters, false);

        return $this->qrBaseForRequest($request).$relative;
    }

    private function qrScanUrlUnreachableFromPhone(string $url): bool
    {
        $host = parse_url($url, PHP_URL_HOST);
        if ($host === false || $host === null || $host === '') {
            return false;
        }

        $h = strtolower((string) $host);

        return $h === '127.0.0.1' || $h === 'localhost' || str_starts_with($h, '127.');
    }

    public function home()
    {
        $categories = Category::orderBy('name')->get();

        // Derniers produits ajoutés par admin
        $latestProducts = Product::with('category')
            ->latest()
            ->take(8)
            ->get();

        return view('shop.home', compact('categories', 'latestProducts'));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();

        $products = Product::with('category')
            ->where('category_id', $category->id)
            ->latest()
            ->paginate(12);

        return view('shop.category', compact('category', 'products'));
    }

    public function product(Request $request, $id)
    {
        $product = Product::with('category')->findOrFail($id);

        // Même chemin que la barre d’adresse (/produit/{id}), pas le lien court /p/{id}
        $qrScanUrl = $this->absoluteUrlForClient($request, 'shop.product', $product->id);
        $qrSvgInline = QrCode::format('svg')
            ->size(320)
            ->margin(2)
            ->errorCorrection('H')
            ->generate($qrScanUrl);

        $qrPhoneNeedsLanSetup = $this->qrScanUrlUnreachableFromPhone($qrScanUrl);

        return view('shop.product', compact(
            'product',
            'qrScanUrl',
            'qrSvgInline',
            'qrPhoneNeedsLanSetup',
        ));
    }

    public function visualize($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return view('shop.visualize', compact('product'));
    }

    public function downloadProductPdf(Request $request, $id)
    {
        $product = Product::with('category')->findOrFail($id);
        $productUrl = $this->absoluteUrlForClient($request, 'shop.product', $product->id);
        $scanUrl = $this->absoluteUrlForClient($request, 'shop.product', $product->id);
        $qrSvg = QrCode::format('svg')->size(280)->margin(2)->errorCorrection('H')->generate($scanUrl);
        $qrDataUri = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);

        $pdf = Pdf::loadView('shop.pdf.product-sheet', [
            'product' => $product,
            'productUrl' => $productUrl,
            'scanUrl' => $scanUrl,
            'qrDataUri' => $qrDataUri,
        ]);

        return $pdf->download('fiche-produit-' . $product->id . '.pdf');
    }

    public function productQr(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $scanUrl = $this->absoluteUrlForClient($request, 'shop.product', $product->id);
        $svg = QrCode::format('svg')->size(320)->margin(2)->errorCorrection('H')->generate($scanUrl);

        return response($svg, 200)
            ->header('Content-Type', 'image/svg+xml; charset=utf-8')
            ->header('Cache-Control', 'private, max-age=120');
    }

    public function shortProductRedirect(Request $request, $id)
    {
        Product::query()->findOrFail($id);

        return redirect()->to($this->absoluteUrlForClient($request, 'shop.product', $id));
    }
}
