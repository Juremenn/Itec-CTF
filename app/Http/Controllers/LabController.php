<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LabController extends Controller
{
    /**
     * Challenge 1: SQL Injection Login Bypass Playground
     */
    public function sqliLogin(Request $request): View
    {
        $message = null;
        $sqlError = null;
        $authFailed = false;
        $authenticatedUser = null;
        $flag = null;
        $executedQuery = null;
        $products = DB::table('products')->orderBy('id')->get();

        if ($request->isMethod('post')) {
            $username = (string) $request->input('vuln_username', $request->input('username', ''));
            $password = (string) $request->input('vuln_password', $request->input('password', ''));

            // Normalize copy-pasted URL-encoded '+' payloads (e.g. '+OR+1=1--) typed directly into browser inputs
            if ((str_contains($username, "'") || str_contains($username, '"')) && str_contains($username, '+') && !str_contains($username, ' ')) {
                $username = str_replace('+', ' ', $username);
            }
            if ((str_contains($password, "'") || str_contains($password, '"')) && str_contains($password, '+') && !str_contains($password, ' ')) {
                $password = str_replace('+', ' ', $password);
            }

            // In MySQL/MariaDB, comment syntax '--' requires a trailing whitespace character.
            // Ensure any '--' delimiter has a trailing space so MariaDB treats it as a valid comment.
            $sqlUsername = preg_replace('/--(?!\s)/', '-- ', $username);
            $sqlPassword = preg_replace('/--(?!\s)/', '-- ', $password);

            $rawSql = "SELECT * FROM users WHERE username = '{$sqlUsername}' AND password = '{$sqlPassword}' LIMIT 1";

            // If a block comment /* was started without closing */, append */ to close comment
            if (str_contains($rawSql, '/*') && !str_contains($rawSql, '*/')) {
                $rawSql .= '*/';
            }

            $executedQuery = $rawSql;

            try {
                $user = DB::selectOne($rawSql);
                if ($user) {
                    $userVars = get_object_vars($user);
                    $authenticatedUser = $user->username ?? $user->name ?? $user->email ?? (string) (reset($userVars) ?: 'admin');
                    $message = "Otentikasi berhasil sebagai akun " . htmlspecialchars((string) $authenticatedUser);
                    $flag = 'FLAG{sql1_byp4ss_m4st3r}';
                } else {
                    $authFailed = true;
                    $message = 'Email atau kata sandi tidak valid.';
                }
            } catch (\Throwable $e) {
                // Extract real raw native MySQL / MariaDB error (strip Laravel and SQLSTATE wrappers)
                $err = $e->errorInfo[2] ?? null;
                if (!$err && $e->getPrevious() && isset($e->getPrevious()->errorInfo[2])) {
                    $err = $e->getPrevious()->errorInfo[2];
                }
                if (!$err) {
                    $msg = $e->getMessage();
                    $msg = preg_replace('/^SQLSTATE\[\w+\]:\s*[^:]+:\s*\d*\s*/i', '', $msg);
                    $msg = preg_replace('/\s*\(Connection:.*$/s', '', $msg);
                    $err = trim($msg);
                }
                $sqlError = $err;
                $message = $sqlError;
            }
        }

        return view('labs.sqli_login', compact('message', 'sqlError', 'authFailed', 'authenticatedUser', 'flag', 'executedQuery', 'products'));
    }

    /**
     * Challenge 2: SQL Injection UNION Data Exfiltration Playground
     */
    public function sqliSearch(Request $request): View
    {
        $q = $request->query('q', '');
        $results = [];
        $error = null;
        $executedQuery = null;

        if ($q !== '') {
            $sqlQ = $q;
            if ((str_contains($sqlQ, "'") || str_contains($sqlQ, '"')) && str_contains($sqlQ, '+') && !str_contains($sqlQ, ' ')) {
                $sqlQ = str_replace('+', ' ', $sqlQ);
            }
            $sqlQ = preg_replace('/--(?!\s)/', '-- ', $sqlQ);

            $rawSql = "SELECT id, name, category, price, description FROM products WHERE name LIKE '%{$sqlQ}%'";
            $executedQuery = $rawSql;

            try {
                $results = DB::select($rawSql);
            } catch (\Throwable $e) {
                $err = $e->errorInfo[2] ?? null;
                if (!$err && $e->getPrevious() && isset($e->getPrevious()->errorInfo[2])) {
                    $err = $e->getPrevious()->errorInfo[2];
                }
                if (!$err) {
                    $msg = $e->getMessage();
                    $msg = preg_replace('/^SQLSTATE\[\w+\]:\s*[^:]+:\s*\d*\s*/i', '', $msg);
                    $msg = preg_replace('/\s*\(Connection:.*$/s', '', $msg);
                    $err = trim($msg);
                }
                $error = $err;
            }
        } else {
            $results = DB::table('products')->limit(5)->get();
        }

        return view('labs.sqli_search', compact('q', 'results', 'error', 'executedQuery'));
    }

    /**
     * Challenge 3: Insecure Direct Object Reference (IDOR) Playground
     */
    public function idor(Request $request): View
    {
        $id = $request->query('id', '1');
        $profile = DB::table('profiles')->where('id', $id)->first();

        return view('labs.idor', compact('id', 'profile'));
    }

    /**
     * Challenge 4: Reflected Cross-Site Scripting (XSS) Playground
     */
    public function xss(Request $request): View
    {
        $search = $request->query('q', '');
        $flag = null;

        if ($search !== '' && (stripos($search, '<script') !== false || stripos($search, 'onerror=') !== false || stripos($search, 'onload=') !== false || stripos($search, 'javascript:') !== false)) {
            $flag = 'FLAG{xss_r3fl3ct3d_pwn3d}';
        }

        return view('labs.xss', compact('search', 'flag'));
    }

    /**
     * Hidden Console for Challenge 5 (Recon / Info Disclosure)
     */
    public function hiddenDebugConsole(): View
    {
        $flag = 'FLAG{h1dd3n_p4n3l_f0und}';
        return view('labs.hidden_console', compact('flag'));
    }

    /**
     * Normal Web Lab 2: OS Command Injection (Ping Diagnostic Utility)
     */
    public function cmdPing(Request $request): View
    {
        $host = trim((string) $request->input('host', ''));
        $output = null;

        if ($request->isMethod('post') && $host !== '') {
            $lines = [];
            $segments = preg_split('/\s*(?:;|&&|\|\||\|)\s*/', $host) ?: [$host];
            $targetHost = trim($segments[0]);

            if ($targetHost !== '') {
                $safeHost = preg_replace('/[^a-zA-Z0-9.\-]/', '', $targetHost) ?: '127.0.0.1';
                $lines[] = "PING {$safeHost} ({$safeHost}) 56(84) bytes of data.";
                $lines[] = "64 bytes from {$safeHost}: icmp_seq=1 ttl=64 time=0.042 ms";
                $lines[] = "--- {$safeHost} ping statistics ---";
                $lines[] = "1 packets transmitted, 1 received, 0% packet loss";
            }

            // Evaluate injected shell segments in an isolated virtual filesystem
            $virtualFs = [
                'index.php'  => "<?php // ShopEZ Diagnostic Gateway\n",
                'config.php' => "<?php define('APP_ENV', 'production');\n",
                'flag.txt'   => "FLAG{cmd_1nj3ct10n_sh3ll}\n",
            ];

            $injected = array_slice($segments, 1);
            if (preg_match('/\$\(([^)]+)\)|`([^`]+)`/', $host, $m)) {
                $injected[] = trim($m[1] ?: $m[2]);
            }

            foreach ($injected as $cmdRaw) {
                $cmd = trim($cmdRaw);
                if ($cmd === '') {
                    continue;
                }

                if (preg_match('/^(ls|dir)(\s+.*)?$/i', $cmd)) {
                    $lines[] = implode("\n", array_keys($virtualFs));
                } elseif (preg_match('/^pwd$/i', $cmd)) {
                    $lines[] = '/var/www/html/netdiag';
                } elseif (preg_match('/^(whoami|id)$/i', $cmd, $who)) {
                    $lines[] = strtolower($who[1]) === 'id'
                        ? 'uid=33(www-data) gid=33(www-data) groups=33(www-data)'
                        : 'www-data';
                } elseif (preg_match('/^(cat|head|tail|more|less)\s+(\S+)/i', $cmd, $fileMatch)) {
                    $fname = basename($fileMatch[2]);
                    if (isset($virtualFs[$fname])) {
                        $lines[] = rtrim($virtualFs[$fname]);
                    } else {
                        $lines[] = "cat: {$fileMatch[2]}: No such file or directory";
                    }
                } else {
                    $lines[] = "sh: 1: " . strtok($cmd, ' ') . ": command restricted in lab sandbox (try ls, pwd, id, cat)";
                }
            }

            $output = implode("\n", $lines);
        }

        return view('labs.cmd_ping', compact('host', 'output'));
    }

    /**
     * Normal Web Lab 3: Broken Access Control via JWT Role Tampering
     */
    public function jwtPortal(Request $request): View
    {
        $secret = 'secret123';
        $b64UrlEncode = static fn(string $data): string => rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
        $b64UrlDecode = static function (string $data): string|false {
            $pad = strlen($data) % 4;
            if ($pad) {
                $data .= str_repeat('=', 4 - $pad);
            }
            return base64_decode(strtr($data, '-_', '+/'), true);
        };

        $defaultHeader = $b64UrlEncode(json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
        $defaultPayload = $b64UrlEncode(json_encode(['sub' => '1042', 'username' => 'mitra_tamu', 'role' => 'guest']));
        $defaultSig = $b64UrlEncode(hash_hmac('sha256', "{$defaultHeader}.{$defaultPayload}", $secret, true));
        $defaultToken = "{$defaultHeader}.{$defaultPayload}.{$defaultSig}";

        $token = trim((string) $request->input('token', $defaultToken));
        $decodedHeader = null;
        $decodedPayload = null;
        $error = null;
        $flag = null;
        $role = 'guest';

        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            $error = 'Format JWT tidak valid. Token harus terdiri dari 3 bagian (header.payload.signature).';
        } else {
            [$h64, $p64, $s64] = $parts;
            $hJson = $b64UrlDecode($h64);
            $pJson = $b64UrlDecode($p64);
            $decodedHeader = $hJson !== false ? json_decode($hJson, true) : null;
            $decodedPayload = $pJson !== false ? json_decode($pJson, true) : null;

            if (!is_array($decodedHeader) || !is_array($decodedPayload)) {
                $error = 'Gagal mendekode Base64URL header atau payload JWT.';
            } else {
                $alg = strtolower((string) ($decodedHeader['alg'] ?? ''));
                $valid = false;

                if ($alg === 'none') {
                    // Vulnerable: accepts unsigned "alg": "none" tokens
                    $valid = true;
                } elseif ($alg === 'hs256') {
                    $expectedSig = $b64UrlEncode(hash_hmac('sha256', "{$h64}.{$p64}", $secret, true));
                    $valid = hash_equals($expectedSig, $s64);
                    if (!$valid) {
                        $error = 'Signature HS256 tidak cocok dengan secret server.';
                    }
                } else {
                    $error = 'Algoritma JWT tidak didukung: ' . htmlspecialchars((string) ($decodedHeader['alg'] ?? 'unknown'));
                }

                if ($valid) {
                    $role = (string) ($decodedPayload['role'] ?? 'guest');
                    if (strtolower($role) === 'admin') {
                        $flag = 'FLAG{jwt_t0k3n_f0rg3ry}';
                    }
                }
            }
        }

        return view('labs.jwt_portal', compact('token', 'defaultToken', 'decodedHeader', 'decodedPayload', 'role', 'error', 'flag'));
    }
}

