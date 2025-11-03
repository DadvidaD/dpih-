// FILE: assets/js/script.js
document.addEventListener('DOMContentLoaded', function() {
  // Auto-refresh alerts area (if present)
  if (document.querySelector('#alerts-area')) {
    const refresh = () => {
      fetch('/DPIH/api/get_alerts.php')
        .then(r => r.json())
        .then(data => {
          const container = document.querySelector('#alerts-area');
          container.innerHTML = '';
          data.forEach(a => {
            const div = document.createElement('div');
            div.className = 'alert-box ' + a.level.toLowerCase();
            div.innerHTML = `<strong>${a.title} (${a.level})</strong><div>${a.description}</div><small>${a.created_at}</small>`;
            container.appendChild(div);
          });
        }).catch(err => console.error('alerts fetch', err));
    };
    refresh();
    setInterval(refresh, 30000); // every 30s
  }

  // Initialize leaflet map if container exists
  if (document.getElementById('report-map')) {
    const map = L.map('report-map').setView([12.8797, 121.7740], 6); // Philippines center
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
      attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // If markers passed via data-markers attribute (JSON)
    const markersJson = document.getElementById('report-map').dataset.markers;
    if (markersJson) {
      try {
        const markers = JSON.parse(markersJson);
        markers.forEach(m => {
          const mk = L.marker([m.lat, m.lng]).addTo(map);
          mk.bindPopup(`<strong>${m.disaster_type}</strong><br>${m.location}<br>${m.created_at}`);
        });
      } catch (e) {
        console.error('invalid markers', e);
      }
    }

    // Allow user to click to select coordinates if form present
    const latInput = document.querySelector('input[name="latitude"]');
    const lngInput = document.querySelector('input[name="longitude"]');
    if (latInput && lngInput) {
      map.on('click', function(e) {
        latInput.value = e.latlng.lat.toFixed(6);
        lngInput.value = e.latlng.lng.toFixed(6);
      });
    }
  }
});
