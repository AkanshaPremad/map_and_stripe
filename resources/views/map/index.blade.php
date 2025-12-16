<!-- OpenStreetMap + leaflet.js

map-index.php -->
<x-app-layout>
    <div class="container mx-auto p-6">
        <h3 class="text-xl font-bold mb-4">OpenStreetMap</h3>

        <input 
            id="search" 
            class="border p-2 w-full mb-3"
            placeholder="Search place and press Enter"
        >

        <div id="map" style="height:500px;"></div>
    </div>

    <!-- Leaflet CSS -->
    <link 
        rel="stylesheet" 
        href="https://unpkg.com/leaflet/dist/leaflet.css"
    />

    <!-- Leaflet JS -->
    <script 
        src="https://unpkg.com/leaflet/dist/leaflet.js">
    </script>

    <script>
        var map = L.map('map').setView([28.6139, 77.2090], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        var marker;

        document.getElementById('search').addEventListener('keyup', function (e) {
            if (e.key === "Enter") {

                let placeName = this.value;

                fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${placeName}`)
                    .then(res => res.json())
                    .then(data => {
                        if (data.length === 0) {
                            alert('Place not found');
                            return;
                        }

                        let lat = data[0].lat;
                        let lon = data[0].lon;

                        map.setView([lat, lon], 14);

                        if (marker) map.removeLayer(marker);

                        marker = L.marker([lat, lon]).addTo(map);

                        savePlace(placeName, lat, lon);
                    });
            }
        });

        function savePlace(name, lat, lng) {
            fetch('/api/place/save', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ name, lat, lng })
            });
        }
    </script>
</x-app-layout> 
