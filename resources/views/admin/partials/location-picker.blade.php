@php
    $latitude = old($latitudeField, $latitude ?? '');
    $longitude = old($longitudeField, $longitude ?? '');
    $isRequired = $required ?? false;
@endphp

<div class="mb-3 location-picker" data-latitude="{{ $latitude }}" data-longitude="{{ $longitude }}" data-required="{{ $isRequired ? 'true' : 'false' }}">
    <label class="form-label">Pilih lokasi pada peta</label>
    <p class="form-text mt-0">Klik peta untuk memasang pin. Pin juga dapat digeser untuk menyesuaikan lokasi.</p>
    <div class="border rounded overflow-hidden bg-light" data-map style="height: 300px" aria-label="Peta untuk memilih lokasi"></div>
    <input data-latitude-input name="{{ $latitudeField }}" type="hidden" value="{{ $latitude }}" @if ($isRequired) required @endif>
    <input data-longitude-input name="{{ $longitudeField }}" type="hidden" value="{{ $longitude }}" @if ($isRequired) required @endif>
    <div class="form-text mt-2" data-coordinates>
        @if ($latitude !== '' && $longitude !== '')
            Koordinat terpilih: {{ $latitude }}, {{ $longitude }}
        @else
            Belum ada lokasi yang dipilih.
        @endif
    </div>
</div>

@once
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        function initLocationPickers() {
            document.querySelectorAll('.location-picker').forEach(function (picker) {
            if (picker.dataset.initialized === 'true') return;
            picker.dataset.initialized = 'true';

            var latitudeInput = picker.querySelector('[data-latitude-input]');
            var longitudeInput = picker.querySelector('[data-longitude-input]');
            var coordinateText = picker.querySelector('[data-coordinates]');
            var latitude = parseFloat(latitudeInput.value);
            var longitude = parseFloat(longitudeInput.value);
            var hasLocation = Number.isFinite(latitude) && Number.isFinite(longitude);
            var initialPosition = hasLocation ? [latitude, longitude] : [-6.200000, 106.816666];
            var map = L.map(picker.querySelector('[data-map]')).setView(initialPosition, hasLocation ? 15 : 11);
            var marker = null;

            L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
            }).addTo(map);

            function setLocation(location) {
                if (marker) {
                    marker.setLatLng(location);
                } else {
                    marker = L.marker(location, { draggable: true }).addTo(map);
                    marker.on('dragend', function () { setLocation(marker.getLatLng()); });
                }

                latitudeInput.value = location.lat.toFixed(6);
                longitudeInput.value = location.lng.toFixed(6);
                coordinateText.textContent = 'Koordinat terpilih: ' + latitudeInput.value + ', ' + longitudeInput.value;
            }

            if (hasLocation) setLocation({ lat: latitude, lng: longitude });
            map.on('click', function (event) { setLocation(event.latlng); });
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initLocationPickers);
        } else {
            initLocationPickers();
        }
    </script>
@endonce
