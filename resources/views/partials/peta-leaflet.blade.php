<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">
<style>
  .hksis-map-section { padding: 64px 0; }
  .hksis-map-section h2 { text-align: center; margin: 0 0 24px; }
  #hksis-map { height: 480px; border-radius: 16px; overflow: hidden; z-index: 0; }
  .hksis-pin svg { width: 28px; height: 38px; filter: drop-shadow(0 2px 3px rgba(0,0,0,.35)); }
  .hksis-legend { display: flex; gap: 20px; justify-content: center; flex-wrap: wrap; margin-top: 16px; font-size: 16px; }
  .leaflet-container { font-size: 15px; }
  .hksis-legend i { display: inline-block; width: 12px; height: 12px; border-radius: 50%; margin-right: 6px; vertical-align: -1px; }
</style>

<section class="hksis-map-section" id="lokasi" aria-label="Map Plant HK-SIS">
  <div class="wrap">
    <h2>Map Plant HK-SIS</h2>
    <div id="hksis-map" data-lenis-prevent></div>
    <div class="hksis-legend">
      <span><i style="background:#2f80ed"></i>Kantor Pusat</span>
      <span><i style="background:#d32f2f"></i>Plant</span>
      <span><i style="background:#f2b705"></i>Plant Precast</span>
    </div>
  </div>
</section>

<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  var warna = { pusat: '#2f80ed', plant: '#d32f2f', precast: '#f2b705' };

  function pin(jenis) {
    var svg = '<svg viewBox="0 0 24 32" aria-hidden="true"><path fill="' + warna[jenis] +
      '" stroke="#fff" stroke-width="1.5" d="M12 1C5.9 1 1 5.8 1 11.7 1 19.8 12 31 12 31s11-11.2 11-19.3C23 5.8 18.1 1 12 1z"/>' +
      '<circle cx="12" cy="11.5" r="4" fill="#fff"/></svg>';
    return L.divIcon({ className: 'hksis-pin', html: svg, iconSize: [28, 38], iconAnchor: [14, 38], popupAnchor: [0, -34] });
  }

  var titik = [
    { nama: 'HK-SIS Bangkinang 1', jenis: 'plant', lat: 0.40307768063843924, lng: 101.24597843058378,
      alamat: 'Jl. Raya Bangkinang PTP V KM. 01 Ds. Sungai Pinang Kec. Tambang, Kampar – Riau' },
    { nama: 'PT HK-SIS Pusat', jenis: 'pusat', lat: -6.245413703374144, lng: 106.87337131332713 },
    { nama: 'HK-SIS Plant Bangkinang', jenis: 'plant', lat: 0.4501920486309161, lng: 101.14913488437548 },
    { nama: 'HK-SIS Plant Jambi II', jenis: 'plant', lat: -1.8307880456142425, lng: 103.62390916573675 },
    { nama: 'HK-SIS Plant Jambi I', jenis: 'plant', lat: -1.7326138987304642, lng: 103.56782225581918 },
    { nama: 'HK-SIS Asembakor Ready Mix', jenis: 'plant', lat: -7.740127, lng: 113.458058 },
    { nama: 'HK-SIS Plant Mendis Jaya', jenis: 'plant', lat: -2.0420274747231035, lng: 103.73368669999999 },
    { nama: 'HK-SIS Plant Tenggaro', jenis: 'plant', lat: -2.6146724115135775, lng: 104.02240258650848 },
    { nama: 'HK-SIS Plant Air Hitam', jenis: 'plant', lat: 0.5353973079539599, lng: 101.39974488760117 },
    { nama: 'HK-SIS Plant Lubuk Lancang', jenis: 'plant', lat: -2.844930828563378, lng: 104.29889849453076 },
    { nama: 'HK-SIS Plant Simpang Tungkal', jenis: 'plant', lat: -2.341487379226271, lng: 103.9232345249002 },
    { nama: 'HK-SIS Plant Tanjung Kerang', jenis: 'plant', lat: -2.810064306672456, lng: 104.15126133988775 },
    { nama: 'HK-SIS Plant Simpang Ness Readymix', jenis: 'plant', lat: -1.6184256861314508, lng: 103.48821926097945 },
    { nama: 'HK-SIS Plant Peninggalan Precast', jenis: 'precast', lat: -2.4256152892981686, lng: 103.9336278535198 },
    { nama: 'HK-SIS Plant Gajah Mati Precast', jenis: 'precast', lat: -2.8104100554267335, lng: 104.15929402431593 },
    { nama: 'HK-SIS Plant Jambi II Precast', jenis: 'precast', lat: -1.6183143914011466, lng: 103.48796693902013 },
    { nama: 'HK-SIS Plant Betujam III Supat Timur', jenis: 'plant', lat: -2.7373966174481192, lng: 104.04019579913108 },
    { nama: 'HK-SIS Plant Dusun Empat', jenis: 'plant', lat: -2.856102835236172, lng: 104.3204334680145 },
    { nama: 'HK-SIS Plant Garuda Sakti', jenis: 'plant', lat: 0.5186765231041233, lng: 101.32263742645279 },
    { nama: 'HK-SIS Plant Gajah Mati Readymix', jenis: 'plant', lat: -2.8106252955060675, lng: 104.15921763584805 }
  ];

  var map = L.map('hksis-map', { scrollWheelZoom: false });
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
  }).addTo(map);

  var bounds = [];
  titik.forEach(function (t) {
    var isi = '<strong>' + t.nama + '</strong>' + (t.alamat ? '<br>Alamat : ' + t.alamat : '');
    L.marker([t.lat, t.lng], { icon: pin(t.jenis), title: t.nama }).addTo(map).bindPopup(isi);
    bounds.push([t.lat, t.lng]);
  });
  map.fitBounds(bounds, { padding: [30, 30] });

  // zoom pakai scroll hanya setelah peta diklik, supaya tidak bentrok dengan scroll halaman
  map.on('click', function () { map.scrollWheelZoom.enable(); });
  map.on('mouseout', function () { map.scrollWheelZoom.disable(); });
});
</script>