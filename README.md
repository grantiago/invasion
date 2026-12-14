# Boise Invasion Map

Interactive Leaflet map of Section 8 / public housing, NGO housing, homeless shelters, soup kitchens, refugee-serving organizations, and recent Ada County crime in the Boise area.

## Features

- Grouped layer control for housing types (Boise City, Private, NGO), shelters, soup kitchens, NGO HQs, and churches
- Marker size scales with number of units or beds
- Collapsible sidebar with unit/bed totals and click-to-zoom list
- Three base layers: OpenStreetMap, Esri Imagery, Esri Topo
- Recent crime overlay (violent / property / other) as semi-transparent density circles
- Crime data loaded live via PHP proxy with 6-hour file cache
- Mobile-friendly layout (map on top, sidebar below)
- Standalone HTML with embedded housing data; crime fetched at runtime
- Popups with address, units/beds, and notes
- Ready to drop on any LNMP host with write access for the crime cache
- Made with Grok

</www/rivers/dev/maps/boise_invasion/>
