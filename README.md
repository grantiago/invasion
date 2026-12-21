# Boise Community Resources Map

Interactive Leaflet map of public and assisted housing, shelters, meal programs, refugee and immigrant services, and places of worship in the Boise area, with an optional Ada County crime overlay.

## Files

- `index.html` – the map (static; runs on Vercel or any static host)
- `boise_resources.geojson` – the single data source for all resource points. Edit this to add or change locations.
- `crime.php` – legacy PHP proxy for the crime data, no longer used by `index.html`

## Adding a category

Add the feature(s) to `boise_resources.geojson` with a `category` property, then add a matching entry to the `CATEGORIES` array at the top of the script in `index.html` (name, layer-control group, color, and whether to total by `units` or by `count`). The layer control, legend and sidebar are all built from that array.

## Features

- Grouped layer control: Housing, Services, Places of Worship, Crime
- Marker size scales with number of units or beds
- Collapsible sidebar with totals and click-to-zoom list
- Base layers: OpenStreetMap, Esri Imagery, Esri Topo
- Crime overlay (violent / property / other), off by default, fetched directly from the Ada County CrimeMapper ArcGIS service and cached in the browser session for 30 minutes
- Mobile-friendly layout (map on top, sidebar below)
