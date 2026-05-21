# Skrip Otomatisasi Port Forwarding (SSH Tunnel) Sekarsari
# Menggunakan localhost.run untuk mengekspos port lokal ke internet secara aman

$backendProcess = $null
$frontendProcess = $null

$envPath = Join-Path $PSScriptRoot "sekarsari-frontend\.env"
$backupPath = Join-Path $PSScriptRoot "sekarsari-frontend\.env.bak"

$apiEnvPath = Join-Path $PSScriptRoot "sekarsari-api\.env"
$apiBackupPath = Join-Path $PSScriptRoot "sekarsari-api\.env.bak"

$backendLog = Join-Path $PSScriptRoot "backend_tunnel.log"
$backendLogErr = Join-Path $PSScriptRoot "backend_tunnel_err.log"
$frontendLog = Join-Path $PSScriptRoot "frontend_tunnel.log"
$frontendLogErr = Join-Path $PSScriptRoot "frontend_tunnel_err.log"

# Memastikan UTF-8 output di konsol
[Console]::OutputEncoding = [System.Text.Encoding]::UTF8

try {
    Write-Host "==========================================================" -ForegroundColor Yellow
    Write-Host " MEMULAI SETUP PORT FORWARDING..." -ForegroundColor Cyan -BackgroundColor Black
    Write-Host "==========================================================" -ForegroundColor Yellow

    # Membersihkan koneksi ssh/tunnel sebelumnya jika ada
    Write-Host "Membersihkan koneksi ssh/tunnel lama..." -ForegroundColor DarkGray
    Stop-Process -Name "ssh" -Force -ErrorAction SilentlyContinue
    Start-Sleep -Seconds 1

    # 1. Membuat Backup .env (Frontend & Backend)
    if (Test-Path $envPath) {
        Copy-Item -Path $envPath -Destination $backupPath -Force
        Write-Host "[1/4] Backup .env frontend berhasil dibuat." -ForegroundColor Green
    } else {
        Write-Warning "[1/4] File .env frontend tidak ditemukan di $envPath"
    }

    if (Test-Path $apiEnvPath) {
        Copy-Item -Path $apiEnvPath -Destination $apiBackupPath -Force
        Write-Host "[1/4] Backup .env backend berhasil dibuat." -ForegroundColor Green
    } else {
        Write-Warning "[1/4] File .env backend tidak ditemukan di $apiEnvPath"
    }

    # 2. Menjalankan Tunnel untuk Backend (Port 8000)
    if (Test-Path $backendLog) { Remove-Item $backendLog -ErrorAction SilentlyContinue }
    if (Test-Path $backendLogErr) { Remove-Item $backendLogErr -ErrorAction SilentlyContinue }
    Write-Host "[2/4] Menghubungkan tunnel backend (port 8000) ke localhost.run..." -ForegroundColor Cyan
    
    # Menggunakan -tt untuk memaksa alokasi TTY sehingga output URL langsung ditulis (tidak ter-buffer)
    $backendProcess = Start-Process -FilePath "ssh" -ArgumentList "-o StrictHostKeyChecking=no -tt -R 80:127.0.0.1:8000 nokey@localhost.run" -NoNewWindow -PassThru -RedirectStandardOutput $backendLog -RedirectStandardError $backendLogErr

    # Menunggu dan mengambil URL Backend terbaru
    $backendUrl = $null
    $timeout = 20
    $elapsed = 0
    while ($elapsed -lt $timeout) {
        Start-Sleep -Seconds 1
        $elapsed++
        if (Test-Path $backendLog) {
            $content = Get-Content -Path $backendLog -Raw -ErrorAction SilentlyContinue
            if ($content) {
                $matches_all = [regex]::Matches($content, "https://[a-zA-Z0-9-.]+\.lhr\.life")
                if ($matches_all.Count -gt 0) {
                    $backendUrl = $matches_all[$matches_all.Count - 1].Value
                    break
                }
            }
        }
    }

    if (-not $backendUrl) {
        # Tampilkan isi log untuk debug jika gagal
        if (Test-Path $backendLog) {
            $logContent = Get-Content -Path $backendLog -Raw -ErrorAction SilentlyContinue
            Write-Host "Isi log ssh backend (stdout):" -ForegroundColor DarkGray
            Write-Host $logContent -ForegroundColor DarkGray
        }
        if (Test-Path $backendLogErr) {
            $logErrContent = Get-Content -Path $backendLogErr -Raw -ErrorAction SilentlyContinue
            Write-Host "Isi log ssh backend (stderr):" -ForegroundColor DarkGray
            Write-Host $logErrContent -ForegroundColor DarkGray
        }
        throw "Gagal mendapatkan URL publik backend dari localhost.run setelah menunggu $timeout detik."
    }
    Write-Host "      Backend URL Publik: $backendUrl" -ForegroundColor Green

    # Update APP_URL di .env Backend
    if (Test-Path $apiEnvPath) {
        $apiEnvContent = Get-Content -Path $apiEnvPath
        $newApiEnvContent = @()
        $appUrlUpdated = $false
        foreach ($line in $apiEnvContent) {
            if ($line -like "APP_URL=*") {
                $newApiEnvContent += "APP_URL=$backendUrl"
                $appUrlUpdated = $true
            } else {
                $newApiEnvContent += $line
            }
        }
        if (-not $appUrlUpdated) { $newApiEnvContent += "APP_URL=$backendUrl" }
        $newApiEnvContent | Set-Content -Path $apiEnvPath
        Write-Host "      APP_URL backend berhasil diperbarui ke URL tunnel." -ForegroundColor Green

        # Clear Laravel config cache secara otomatis
        $apiDir = Join-Path $PSScriptRoot "sekarsari-api"
        if (Test-Path (Join-Path $apiDir "artisan")) {
            Write-Host "      Membersihkan cache konfigurasi Laravel..." -ForegroundColor DarkGray
            Push-Location $apiDir
            php artisan config:clear
            Pop-Location
        }
    }

    # 3. Menjalankan Tunnel untuk Frontend (Port 3000)
    if (Test-Path $frontendLog) { Remove-Item $frontendLog -ErrorAction SilentlyContinue }
    if (Test-Path $frontendLogErr) { Remove-Item $frontendLogErr -ErrorAction SilentlyContinue }
    Write-Host "[3/4] Menghubungkan tunnel frontend (port 3000) ke localhost.run..." -ForegroundColor Cyan
    
    # Menggunakan -tt untuk memaksa alokasi TTY sehingga output URL langsung ditulis (tidak ter-buffer)
    $frontendProcess = Start-Process -FilePath "ssh" -ArgumentList "-o StrictHostKeyChecking=no -tt -R 80:127.0.0.1:3000 nokey@localhost.run" -NoNewWindow -PassThru -RedirectStandardOutput $frontendLog -RedirectStandardError $frontendLogErr

    # Menunggu dan mengambil URL Frontend terbaru
    $frontendUrl = $null
    $elapsed = 0
    while ($elapsed -lt $timeout) {
        Start-Sleep -Seconds 1
        $elapsed++
        if (Test-Path $frontendLog) {
            $content = Get-Content -Path $frontendLog -Raw -ErrorAction SilentlyContinue
            if ($content) {
                $matches_all = [regex]::Matches($content, "https://[a-zA-Z0-9-.]+\.lhr\.life")
                if ($matches_all.Count -gt 0) {
                    $frontendUrl = $matches_all[$matches_all.Count - 1].Value
                    break
                }
            }
        }
    }

    if (-not $frontendUrl) {
        # Tampilkan isi log untuk debug jika gagal
        if (Test-Path $frontendLog) {
            $logContent = Get-Content -Path $frontendLog -Raw -ErrorAction SilentlyContinue
            Write-Host "Isi log ssh frontend (stdout):" -ForegroundColor DarkGray
            Write-Host $logContent -ForegroundColor DarkGray
        }
        if (Test-Path $frontendLogErr) {
            $logErrContent = Get-Content -Path $frontendLogErr -Raw -ErrorAction SilentlyContinue
            Write-Host "Isi log ssh frontend (stderr):" -ForegroundColor DarkGray
            Write-Host $logErrContent -ForegroundColor DarkGray
        }
        throw "Gagal mendapatkan URL publik frontend dari localhost.run setelah menunggu $timeout detik."
    }
    Write-Host "      Frontend URL Publik: $frontendUrl" -ForegroundColor Green

    # 4. Memperbarui .env Frontend
    if (Test-Path $envPath) {
        Write-Host "[4/4] Memperbarui file .env frontend..." -ForegroundColor Cyan
        $envContent = Get-Content -Path $envPath
        $newEnvContent = @()
        $apiUpdated = $false
        $siteUpdated = $false
        foreach ($line in $envContent) {
            if ($line -like "NUXT_PUBLIC_API_BASE=*") {
                $newEnvContent += "NUXT_PUBLIC_API_BASE=$backendUrl/api"
                $apiUpdated = $true
            } elseif ($line -like "NUXT_PUBLIC_SITE_URL=*") {
                $newEnvContent += "NUXT_PUBLIC_SITE_URL=$frontendUrl"
                $siteUpdated = $true
            } else {
                $newEnvContent += $line
            }
        }
        if (-not $apiUpdated) { $newEnvContent += "NUXT_PUBLIC_API_BASE=$backendUrl/api" }
        if (-not $siteUpdated) { $newEnvContent += "NUXT_PUBLIC_SITE_URL=$frontendUrl" }
        $newEnvContent | Set-Content -Path $envPath
        Write-Host "      Konfigurasi .env frontend berhasil diperbarui." -ForegroundColor Green
    }

    # Update tunnel.json Frontend untuk hot-reload tanpa restart dev server
    $tunnelJsonPath = Join-Path $PSScriptRoot "sekarsari-frontend\tunnel.json"
    $tunnelJsonContent = @{
        backendUrl = $backendUrl
        frontendUrl = $frontendUrl
    } | ConvertTo-Json
    $tunnelJsonContent | Set-Content -Path $tunnelJsonPath -Force
    Write-Host "      tunnel.json frontend berhasil diperbarui dengan URL tunnel baru." -ForegroundColor Green

    Write-Host "==========================================================" -ForegroundColor Yellow
    Write-Host " PORT FORWARDING BERHASIL DIKONFIGURASI!" -ForegroundColor Green
    Write-Host "==========================================================" -ForegroundColor Yellow
    Write-Host "  URL Frontend Publik : $frontendUrl" -ForegroundColor Cyan
    Write-Host "  URL Backend Publik  : $backendUrl" -ForegroundColor Cyan
    Write-Host "==========================================================" -ForegroundColor Yellow
    Write-Host "  MONITORING TEROWONGAN AKTIF:" -ForegroundColor Magenta
    Write-Host "  Skrip memantau koneksi tunnel di latar belakang." -ForegroundColor Yellow
    Write-Host "  Jika terputus & tersambung kembali, URL akan diperbarui otomatis!" -ForegroundColor Yellow
    Write-Host "  Tekan [Ctrl + C] untuk mematikan tunnel & restore kembali." -ForegroundColor Red
    Write-Host "==========================================================" -ForegroundColor Yellow

    $lastBackendUrl = $backendUrl
    $lastFrontendUrl = $frontendUrl

    while ($true) {
        if ($backendProcess -and -not $backendProcess.HasExited -and $frontendProcess -and -not $frontendProcess.HasExited) {
            # Baca log untuk melihat apakah ada reconnection
            $backendContent = Get-Content -Path $backendLog -Raw -ErrorAction SilentlyContinue
            $frontendContent = Get-Content -Path $frontendLog -Raw -ErrorAction SilentlyContinue

            $backendMatches = [regex]::Matches($backendContent, "https://[a-zA-Z0-9-.]+\.lhr\.life")
            $frontendMatches = [regex]::Matches($frontendContent, "https://[a-zA-Z0-9-.]+\.lhr\.life")

            $currentBackendUrl = $lastBackendUrl
            $currentFrontendUrl = $lastFrontendUrl

            if ($backendMatches.Count -gt 0) {
                $currentBackendUrl = $backendMatches[$backendMatches.Count - 1].Value
            }
            if ($frontendMatches.Count -gt 0) {
                $currentFrontendUrl = $frontendMatches[$frontendMatches.Count - 1].Value
            }

            if ($currentBackendUrl -ne $lastBackendUrl -or $currentFrontendUrl -ne $lastFrontendUrl) {
                $lastBackendUrl = $currentBackendUrl
                $lastFrontendUrl = $currentFrontendUrl

                Write-Host "`n[TUNNEL DETECTED CHANGE] Koneksi terowongan diperbarui!" -ForegroundColor Yellow
                Write-Host "  URL Frontend Baru : $lastFrontendUrl" -ForegroundColor Cyan
                Write-Host "  URL Backend Baru  : $lastBackendUrl" -ForegroundColor Cyan

                # Update tunnel.json Frontend
                $tunnelJsonContent = @{
                    backendUrl = $lastBackendUrl
                    frontendUrl = $lastFrontendUrl
                } | ConvertTo-Json
                $tunnelJsonContent | Set-Content -Path $tunnelJsonPath -Force
                Write-Host "      tunnel.json berhasil diperbarui secara dinamis!" -ForegroundColor Green

                # Update .env Frontend
                if (Test-Path $envPath) {
                    $envContent = Get-Content -Path $envPath
                    $newEnvContent = @()
                    foreach ($line in $envContent) {
                        if ($line -like "NUXT_PUBLIC_API_BASE=*") {
                            $newEnvContent += "NUXT_PUBLIC_API_BASE=$lastBackendUrl/api"
                        } elseif ($line -like "NUXT_PUBLIC_SITE_URL=*") {
                            $newEnvContent += "NUXT_PUBLIC_SITE_URL=$lastFrontendUrl"
                        } else {
                            $newEnvContent += $line
                        }
                    }
                    $newEnvContent | Set-Content -Path $envPath
                }

                # Update .env Backend
                if (Test-Path $apiEnvPath) {
                    $apiEnvContent = Get-Content -Path $apiEnvPath
                    $newApiEnvContent = @()
                    foreach ($line in $apiEnvContent) {
                        if ($line -like "APP_URL=*") {
                            $newApiEnvContent += "APP_URL=$lastBackendUrl"
                        } else {
                            $newApiEnvContent += $line
                        }
                    }
                    $newApiEnvContent | Set-Content -Path $apiEnvPath
                    # Clear config cache
                    php artisan config:clear --quiet
                }
            }
        } else {
            Write-Host "[WARNING] Salah satu proses SSH terowongan terhenti. Mencoba keluar..." -ForegroundColor Red
            break
        }
        Start-Sleep -Seconds 2
    }
} catch {
    Write-Host ""
    Write-Host "Terjadi kesalahan selama inisialisasi:" -ForegroundColor Red
    Write-Host $_ -ForegroundColor Red
    Write-Host ""
} finally {
    Write-Host "Menghentikan tunnel dan membersihkan file sementara..." -ForegroundColor Yellow

    # Stop ssh backend
    if ($backendProcess) {
        Write-Host "Menghentikan tunnel backend (PID: $($backendProcess.Id))...." -ForegroundColor DarkGray
        Stop-Process -Id $backendProcess.Id -Force -ErrorAction SilentlyContinue
    }
    # Stop ssh frontend
    if ($frontendProcess) {
        Write-Host "Menghentikan tunnel frontend (PID: $($frontendProcess.Id))...." -ForegroundColor DarkGray
        Stop-Process -Id $frontendProcess.Id -Force -ErrorAction SilentlyContinue
    }

    # Restore .env Frontend
    if (Test-Path $backupPath) {
        Write-Host "Mengembalikan file .env frontend ke kondisi lokal semula..." -ForegroundColor Green
        Copy-Item -Path $backupPath -Destination $envPath -Force
        Remove-Item -Path $backupPath -ErrorAction SilentlyContinue
    }

    # Restore .env Backend
    if (Test-Path $apiBackupPath) {
        Write-Host "Mengembalikan file .env backend ke kondisi lokal semula..." -ForegroundColor Green
        Copy-Item -Path $apiBackupPath -Destination $apiEnvPath -Force
        Remove-Item -Path $apiBackupPath -ErrorAction SilentlyContinue
    }

    # Hapus log sementara jika ada
    Remove-Item -Path $backendLog -ErrorAction SilentlyContinue
    Remove-Item -Path $backendLogErr -ErrorAction SilentlyContinue
    Remove-Item -Path $frontendLog -ErrorAction SilentlyContinue
    Remove-Item -Path $frontendLogErr -ErrorAction SilentlyContinue

    # Restore tunnel.json Frontend
    $tunnelJsonPath = Join-Path $PSScriptRoot "sekarsari-frontend\tunnel.json"
    $defaultTunnelJson = @{
        backendUrl = "http://127.0.0.1:8000"
        frontendUrl = "http://localhost:3000"
    } | ConvertTo-Json
    $defaultTunnelJson | Set-Content -Path $tunnelJsonPath -Force

    Write-Host "Selesai! Sistem kembali ke mode lokal." -ForegroundColor Green
}
