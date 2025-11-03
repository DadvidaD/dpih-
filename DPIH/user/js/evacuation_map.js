// FILE: user/js/evacuation_map.js

document.addEventListener("DOMContentLoaded", function () {
  const mapContainer = document.getElementById("mapid");
  const centerList = document.getElementById("center-list");

  if (!mapContainer) {
    console.error("Map container not found!");
    return;
  }

  // ✅ Initialize Leaflet Map (center temporarily on Manila)
  const map = L.map("mapid").setView([14.5995, 120.9842], 12);

  // ✅ Load OpenStreetMap tiles
  L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
    maxZoom: 18,
    attribution: '© OpenStreetMap contributors',
  }).addTo(map);

  // ✅ Ensure map height always visible
  mapContainer.style.height = "500px";

  // ✅ Get user location
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      (pos) => {
        const lat = pos.coords.latitude;
        const lon = pos.coords.longitude;

        map.setView([lat, lon], 13);

        const userMarker = L.marker([lat, lon]).addTo(map);
        userMarker.bindPopup("<b>You are here</b>").openPopup();

        // ✅ Fetch ranked evacuation centers
        fetch("/DPIH/user/api_nearest_centers.php", {
          method: "POST",
          headers: { "Content-Type": "application/x-www-form-urlencoded" },
          body: new URLSearchParams({ lat, lon }),
        })
          .then((res) => res.json())
          .then((data) => {
            if (!Array.isArray(data) || data.length === 0) {
              centerList.innerHTML = "<p>No open centers found nearby.</p>";
              return;
            }

            let html = "<ul style='list-style:none; padding:0;'>";
            data.forEach((center, index) => {
              const dist = center.distance_km ?? "?";
              const score = center.ai_score ?? 0;
              const highlight = index === 0 ? "background:#e3f2fd;border-left:5px solid #0d47a1;padding-left:10px;" : "";

              html += `
                <li style="margin-bottom:12px; ${highlight}">
                  <strong>${center.name}</strong><br>
                  <small>${center.address}</small><br>
                  <span>Status: <b>${center.status}</b> | Distance: ${dist} km | Score: ${score}</span>
                </li>
              `;

              const marker = L.marker([center.latitude, center.longitude]).addTo(map);
              marker.bindPopup(
                `<b>${center.name}</b><br>${center.address}<br><small>${dist} km away<br>AI Score: ${score}</small>`
              );
            });
            html += "</ul>";
            centerList.innerHTML = html;
          })
          .catch((err) => {
            console.error("Error fetching centers:", err);
            centerList.innerHTML = "<p>Could not load center data.</p>";
          });
      },
      (err) => {
        console.warn("Geolocation failed:", err);
        centerList.innerHTML = "<p>Location access denied. Please enable GPS.</p>";
      }
    );
  } else {
    centerList.innerHTML = "<p>Your browser does not support geolocation.</p>";
  }
});
