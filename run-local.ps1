# ==========================================================
# Skrip Menjalankan Sekarsari Florist di Jaringan Lokal (LAN/Wi-Fi)
# Bisa diakses dari Laptop/PC dan HP dalam satu jaringan Wi-Fi
# ==========================================================

[Console]::OutputEncoding = [System.Text.Encoding]::UTF8

# 1. Reset tunnel.json agar murni menggunakan mode lokal
$tunnelJsonPath = Join-Path $PSScriptRoot "sekarsari-frontend\tunnel.json"
if (Test-Path $tunnelJsonPath) {
    Set-Content -Path $tunnelJsonPath -Value '{"backendUrl":""}' -Encoding UTF8
}

# 2. Deteksi Alamat IP Lokal Utama (Wi-Fi/LAN)
$localIp = "127.0.0.1"
try {
    $socket = New-Object System.Net.Sockets.Socket([System.Net.Sockets.AddressFamily]::InterNetwork, [System.Net.Sockets.SocketType]::Dgram, [System.Net.Sockets.ProtocolType]::Udp)
    $socket.Connect('8.8.8.8', 65530)
    $localIp = $socket.LocalEndPoint.Address.IPAddressToString
    $socket.Close()
} catch {
    # Fallback jika offline total tanpa gateway
    $ips = [System.Net.Dns]::GetHostAddresses([System.Net.Dns]::GetHostName()) | 
        Where-Object { $_.AddressFamily -eq 'InterNetwork' -and $_.IPAddressToString -notlike '127.*' -and $_.IPAddressToString -notlike '169.254.*' }
    if ($ips.Count -gt 0) {
        $localIp = $ips[0].IPAddressToString
    }
}

Clear-Host
Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host "       SEKARSARI FLORIST - LOCAL NETWORK LAUNCHER         " -ForegroundColor Yellow -BackgroundColor DarkBlue
Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host ""
Write-Host " [1] Alamat IP Komputer Anda : $localIp" -ForegroundColor Green
Write-Host ""
Write-Host " >>> CARA BUKA DI HP (Pastikan HP & PC konek ke Wi-Fi yang sama):" -ForegroundColor Yellow
Write-Host "     Buka browser HP: http://${localIp}:3000" -ForegroundColor White -BackgroundColor DarkGreen
Write-Host ""
Write-Host " >>> CARA BUKA DI PC / LAPTOP INI:" -ForegroundColor Yellow
Write-Host "     Buka browser PC: http://localhost:3000" -ForegroundColor White -BackgroundColor DarkBlue
Write-Host ""
Write-Host " >>> BACKEND API:" -ForegroundColor Gray
Write-Host "     http://${localIp}:8000" -ForegroundColor Gray
Write-Host "==========================================================" -ForegroundColor Cyan
Write-Host ""

# 3. Cek Status MySQL (Port 3306)
$mysqlRunning = $false
try {
    $tcp = New-Object System.Net.Sockets.TcpClient
    $tcp.Connect("127.0.0.1", 3306)
    $mysqlRunning = $true
    $tcp.Close()
} catch {
    $mysqlRunning = $false
}

if (-not $mysqlRunning) {
    Write-Host "[PERINGATAN] MySQL belum aktif di port 3306!" -ForegroundColor Yellow
    Write-Host "Silakan buka XAMPP Control Panel dan klik [Start] pada MySQL." -ForegroundColor Yellow
    Write-Host "Menunggu 5 detik sebelum melanjutkan..." -ForegroundColor DarkGray
    Start-Sleep -Seconds 5
} else {
    Write-Host "[OK] MySQL aktif dan siap digunakan." -ForegroundColor Green
}

Write-Host ""
Write-Host "Memulai Laravel Backend (Port 8000)..." -ForegroundColor Cyan
$backendDir = Join-Path $PSScriptRoot "sekarsari-api"
$frontendDir = Join-Path $PSScriptRoot "sekarsari-frontend"

# Jalankan backend di window terpisah agar log bisa dipantau
$backendProcess = Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd `"$backendDir`"; Write-Host '--- SEKARSARI BACKEND (LARAVEL) ---' -ForegroundColor Green; php artisan serve --host=0.0.0.0 --port=8000" -PassThru

# Jalankan frontend di window terpisah
Write-Host "Memulai Nuxt Frontend (Port 3000)..." -ForegroundColor Cyan
$frontendProcess = Start-Process powershell -ArgumentList "-NoExit", "-Command", "cd `"$frontendDir`"; Write-Host '--- SEKARSARI FRONTEND (NUXT) ---' -ForegroundColor Green; npm run dev" -PassThru

Write-Host ""
Write-Host "Kedua server (Backend & Frontend) telah dijalankan di jendela terpisah!" -ForegroundColor Green
Write-Host "Silakan buka di HP Anda: http://${localIp}:3000" -ForegroundColor White -BackgroundColor DarkGreen
Write-Host ""
Write-Host "Tekan sembarang tombol untuk menutup skrip ini (server tetap berjalan di jendela masing-masing)..."
$null = $Host.UI.RawUI.ReadKey("NoEcho,IncludeKeyDown")

