# Mengunduh aset dari https://semenindogreen.co.id/storage ke public/images/site
# Jalankan dari folder project (yang ada file artisan):
#   powershell -ExecutionPolicy Bypass -File scripts\ambil-aset-semenindogreen.ps1
# Aman dijalankan berulang: file yang sudah ada dilewati.

$base = "https://semenindogreen.co.id/storage/"
$dest = Join-Path (Get-Location) "public\images\site"

$files = @(
  "logo.png", "HKSIS Spirit Of Greenovation.png", "portrait.jpg",
  "rd1.jpg", "rd2.jpg", "rd3.jpg", "mutu-readymix.jpg",
  "t-girder.png", "u-girder.png", "i-girder.png", "girder spec.png", "pci.png", "pcu.png",
  "t-girder1.jpg", "t-girder2.jpg", "t-girder3.jpg", "t-girder4.jpg", "t-girder5.jpg",
  "i-girder1.jpg", "i-girder2.jpeg", "I-girder 3.jpeg", "i-girder4.jpeg", "i-girder5.jpg",
  "u-girder1.jpg", "u-girder2.jpg", "u-girder3.jpg",
  "east cross/east-cross-1.jpg", "rimokalisari/rimokalisari-1.jpg",
  "sumo/sumo-1.jpg", "way apu/way apu 1.jpg",
  "cl-1.png", "cl-2.png", "cl-3.png", "cl-4.png", "cl-5.png",
  "cl-6.png", "cl-7.png", "cl-8.png", "cl-9.png", "cl-10.png"
)

foreach ($f in $files) {
  $target = Join-Path $dest ($f -replace "/", "\")
  if (Test-Path $target) { Write-Host "lewati  $f"; continue }

  New-Item -ItemType Directory -Force -Path (Split-Path $target) | Out-Null
  $url = $base + (($f -split "/" | ForEach-Object { [uri]::EscapeDataString($_) }) -join "/")

  try {
    Invoke-WebRequest -Uri $url -OutFile $target -UseBasicParsing
    Write-Host "ok      $f"
  } catch {
    Write-Host "GAGAL   $f  ($($_.Exception.Message))"
  }
}

Write-Host ""
Write-Host "Selesai. Video beranda: simpan file MP4 sebagai public\videos\hero.mp4"
