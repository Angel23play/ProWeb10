  <!-- Leaflet JS -->
  <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
  <div id="map"></div>


  <script>
      // Inicializar mapa
      var userMarker;
      var map = L.map('map').setView([18.7357, -70.1627], 7); // RD centrado

      // Capa de mapa base
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
          attribution: '© SIR'
      }).addTo(map);

      // Simulación de incidencias
      var incidencias = [{
              lat: 18.47,
              lng: -69.90,
              titulo: "Accidente en Santo Domingo",
              tipo: "Accidente"
          },
          {
              lat: 19.45,
              lng: -70.70,
              titulo: "Robo en Santiago",
              tipo: "Robo"
          },
          {
              lat: 18.28,
              lng: -71.21,
              titulo: "Inundación en Azua",
              tipo: "Desastre"
          }
      ];

      // Colores por tipo
      function getColor(tipo) {
          if (tipo === "Accidente") return "red";
          if (tipo === "Robo") return "orange";
          if (tipo === "Desastre") return "green";
          return "blue";
      }

      map.on('click', function(e) {
          var lat = e.latlng.lat.toFixed(5);
          var lng = e.latlng.lng.toFixed(5);


          // Colocar o mover marcador en el mapa
          if (userMarker) {
              userMarker.setLatLng(e.latlng);
          } else {
              userMarker = L.marker(e.latlng).addTo(map);
          }
      });

      // Colocar marcadores
      incidencias.forEach(inc => {
          var marker = L.circleMarker([inc.lat, inc.lng], {
              color: getColor(inc.tipo),
              radius: 10
          }).addTo(map);
          marker.bindPopup("<b>" + inc.titulo + "</b><br>Tipo: " + inc.tipo);
      });
  </script>






