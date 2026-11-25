#!/usr/bin/env bash
# Mengunduh aset dari https://semenindogreen.co.id/storage ke public/images/site
# Jalankan dari folder project:  bash scripts/ambil-aset-semenindogreen.sh
base="https://semenindogreen.co.id/storage"
dest="public/images/site"

files=(
  "logo.png" "HKSIS Spirit Of Greenovation.png" "portrait.jpg"
  "rd1.jpg" "rd2.jpg" "rd3.jpg" "mutu-readymix.jpg"
  "t-girder.png" "u-girder.png" "i-girder.png" "girder spec.png" "pci.png" "pcu.png"
  "t-girder1.jpg" "t-girder2.jpg" "t-girder3.jpg" "t-girder4.jpg" "t-girder5.jpg"
  "i-girder1.jpg" "i-girder2.jpeg" "I-girder 3.jpeg" "i-girder4.jpeg" "i-girder5.jpg"
  "u-girder1.jpg" "u-girder2.jpg" "u-girder3.jpg"
  "east cross/east-cross-1.jpg" "rimokalisari/rimokalisari-1.jpg"
  "sumo/sumo-1.jpg" "way apu/way apu 1.jpg"
  "cl-1.png" "cl-2.png" "cl-3.png" "cl-4.png" "cl-5.png"
  "cl-6.png" "cl-7.png" "cl-8.png" "cl-9.png" "cl-10.png"
)

for f in "${files[@]}"; do
  target="$dest/$f"
  [ -f "$target" ] && { echo "lewati  $f"; continue; }
  mkdir -p "$(dirname "$target")"
  url="$base/$(printf '%s' "$f" | sed 's/ /%20/g')"
  if curl -fsSL "$url" -o "$target"; then echo "ok      $f"; else echo "GAGAL   $f"; rm -f "$target"; fi
done
echo "Selesai. Video beranda: simpan file MP4 sebagai public/videos/hero.mp4"
