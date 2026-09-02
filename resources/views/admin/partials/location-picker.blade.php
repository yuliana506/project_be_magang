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
    @if (config('services.google_maps.key'))
        <script>
            window.initLocationPickers = function () {
                document.querySelectorAll('.location-picker').forEach(function (picker) {
                    if (picker.dataset.initialized === 'true') return;
                    picker.dataset.initialized = 'true';

                    var latitudeInput = picker.querySelector('[data-latitude-input]');
                    var longitudeInput = picker.querySelector('[data-longitude-input]');
                    var coordinateText = picker.querySelector('[data-coordinates]');
                    var latitude = parseFloat(latitudeInput.value);
                    var longitude = parseFloat(longitudeInput.value);
                    var initialPosition = Number.isFinite(latitude) && Number.isFinite(longitude)
                        ? { lat: latitude, lng: longitude }
                        : { lat: -6.200000, lng: 106.816666 };

                    var map = new google.maps.Map(picker.querySelector('[data-map]'), {
                        center: initialPosition,
                        zoom: Number.isFinite(latitude) && Number.isFinite(longitude) ? 15 : 11,
                        mapTypeControl: false,
                        streetViewControl: false,
                    });
                    var marker = new google.maps.Marker({
                        map: map,
                        position: Number.isFinite(latitude) && Number.isFinite(longitude) ? initialPosition : null,
                        draggable: true,
                    });

                    function setLocation(location) {
                        marker.setPosition(location);
                        latitudeInput.value = location.lat().toFixed(6);
                        longitudeInput.value = location.lng().toFixed(6);
                        coordinateText.textContent = 'Koordinat terpilih: ' + latitudeInput.value + ', ' + longitudeInput.value;
                    }

                    map.addListener('click', function (event) { setLocation(event.latLng); });
                    marker.addListener('dragend', function (event) { setLocation(event.latLng); });
                });
            };
        </script>
        <script async defer src="https://maps.googleapis.com/maps/api/js?key={{ urlencode(config('services.google_maps.key')) }}&callback=initLocationPickers"></script>
    @else
        <div class="alert alert-warning mt-2 mb-0" role="alert">
            Peta belum dapat dimuat. Tambahkan <code>GOOGLE_MAPS_API_KEY</code> pada file <code>.env</code> dan aktifkan Maps JavaScript API.
        </div>
    @endif
@endonce
