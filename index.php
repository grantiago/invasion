<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Boise Invasion Map</title>
    <link
      rel="stylesheet"
      href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/leaflet-groupedlayercontrol@0.6.1/dist/leaflet.groupedlayercontrol.min.css"
    />
    <style>
      html,
      body {
        height: 100%;
        margin: 0;
        font-family: system-ui, sans-serif;
      }
      #container {
        height: 100%;
        display: flex;
        flex-direction: column;
      }
      #map {
        flex: 1 1 auto;
        min-height: 50vh;
        width: 100%;
      }
      #sidebar {
        background: white;
        padding: 10px;
        font-size: 13px;
        max-height: 40vh;
        overflow-y: auto;
        box-shadow: 0 -2px 8px rgba(0, 0, 0, 0.15);
        z-index: 1000;
      }
      #sidebar h3 {
        margin: 0 0 8px 0;
        font-size: 15px;
      }
      .group-header {
        font-weight: bold;
        margin: 8px 0 0 0;
        padding: 8px 4px;
        border-bottom: 1px solid #ccc;
        cursor: pointer;
        user-select: none;
        background: #fafafa;
      }
      .group-header:hover {
        background: #f0f0f0;
      }
      .group-header::before {
        content: "▸ ";
        display: inline-block;
        width: 1em;
      }
      .group-header.open::before {
        content: "▾ ";
      }
      .group-items {
        display: none;
        margin-bottom: 6px;
      }
      .group-items.open {
        display: block;
      }
      .item {
        padding: 5px 4px 5px 12px;
        border-bottom: 1px solid #eee;
        cursor: pointer;
      }
      .item:hover {
        background: #f5f5f5;
      }
      .item strong {
        display: block;
      }
      .legend-dot {
        display: inline-block;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        margin-right: 5px;
        vertical-align: middle;
      }
      .leaflet-popup-content {
        font-size: 13.5px;
        line-height: 1.4;
        max-width: 320px;
      }
      @media (min-width: 769px) {
        #container {
          flex-direction: row;
        }
        #map {
          height: 100%;
          flex: 1;
        }
        #sidebar {
          position: absolute;
          top: 10px;
          left: 10px;
          max-width: 340px;
          max-height: 88vh;
          border-radius: 6px;
          box-shadow: 0 2px 8px rgba(0, 0, 0, 0.3);
        }
      }
      @media (max-width: 768px) {
        #sidebar {
          font-size: 14px;
          padding: 12px;
        }
        .item {
          padding: 8px 6px 8px 14px;
        }
      }
    </style>
  </head>
  <body>
    <div id="container">
      <div id="map"></div>
      <div id="sidebar">
        <h3>Boise Invasion Map</h3>
        <div
          id="legend"
          style="margin-bottom: 8px; font-size: 12px; line-height: 1.5"
        ></div>
        <div id="list"></div>
      </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/leaflet-groupedlayercontrol@0.6.1/dist/leaflet.groupedlayercontrol.min.js"></script>
    <script>
      const geojsonData = {
        type: "FeatureCollection",
        features: [
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.1962172, 43.6218576],
            },
            properties: {
              name: "Capitol Plaza",
              address: "700 W Cunningham Pl, Boise, ID",
              phone: "208-345-4907",
              units: 93,
              category: "Boise City Section-8",
              notes: "BCACHA Public Housing",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.335477, 43.6048945] },
            properties: {
              name: "Franklin Plaza",
              address: "1555 W Franklin Rd, Boise, ID",
              phone: "208-345-4907",
              units: 67,
              category: "Boise City Section-8",
              notes: "BCACHA Public Housing",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2162295, 43.6149378],
            },
            properties: {
              name: "Shoreline Plaza",
              address: "675 S 13th St, Boise, ID",
              phone: "208-345-4907",
              units: 45,
              category: "Boise City Section-8",
              notes: "BCACHA Public Housing",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.2440974, 43.595057] },
            properties: {
              name: "BCACHA Office",
              address: "1001 S Orchard St, Boise, ID",
              phone: "208-345-4907",
              units: 0,
              category: "Boise City Section-8",
              notes: "Main office",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2039134, 43.6104183],
            },
            properties: {
              name: "IHFA",
              address: "565 W Myrtle St, Boise, ID",
              phone: "208-331-4700",
              units: 0,
              category: "Boise City Section-8",
              notes: "Idaho Housing and Finance Association",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2132639, 43.6142879],
            },
            properties: {
              name: "12th & River Senior",
              address: "514 S 12th Street, Boise, ID",
              phone: "208-514-1602",
              units: 41,
              category: "Private Section-8",
              notes: "Project-based assisted / accepts vouchers",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2306387, 43.6508597],
            },
            properties: {
              name: "Apple Point Apartments",
              address: "3400 N 34th St, Boise, ID",
              phone: "208-343-6438",
              units: 30,
              category: "Private Section-8",
              notes: "Project-based assisted / accepts vouchers",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2171195, 43.6020785],
            },
            properties: {
              name: "ARC Living Resident Home",
              address: "217 Ruby Street, Boise, ID",
              phone: "208-343-5583",
              units: 16,
              category: "Private Section-8",
              notes: "Project-based assisted / accepts vouchers",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.1907221, 43.6117358],
            },
            properties: {
              name: "Bannock Arms",
              address: "330 E Bannock St, Boise, ID",
              phone: "208-344-3770",
              units: 65,
              category: "Private Section-8",
              notes: "Project-based assisted / accepts vouchers",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2545598, 43.6541915],
            },
            properties: {
              name: "Barton Apartments",
              address: "5306 W State Street, Boise, ID",
              phone: "208-853-1786",
              units: 24,
              category: "Private Section-8",
              notes: "Project-based assisted / accepts vouchers",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.2533193, 43.624624] },
            properties: {
              name: "Centennial Manor",
              address: "661 S Curtis St, Boise, ID",
              phone: "208-344-2164",
              units: 39,
              category: "Private Section-8",
              notes: "Project-based assisted / accepts vouchers",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.2468896, 43.65161] },
            properties: {
              name: "Cottage at Boise",
              address: "3390 Collister Dr, Boise, ID",
              phone: "208-342-3163",
              units: 15,
              category: "Private Section-8",
              notes: "Project-based assisted / accepts vouchers",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.3026133, 43.6206605],
            },
            properties: {
              name: "Dogwood Plaza",
              address: "1755 N Linda Vista Ln, Boise, ID",
              phone: "208-319-0780",
              units: 50,
              category: "Private Section-8",
              notes: "Project-based assisted / accepts vouchers",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2423671, 43.6018439],
            },
            properties: {
              name: "Franklin Grove",
              address: "4929 W Franklin Rd, Boise, ID",
              phone: "208-336-0086",
              units: 40,
              category: "Private Section-8",
              notes: "Project-based assisted / accepts vouchers",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.1748018, 43.5746764],
            },
            properties: {
              name: "Greenbriar",
              address: "693 E Old Saybrook Ln, Boise, ID",
              phone: "208-342-2930",
              units: 47,
              category: "Private Section-8",
              notes: "Project-based assisted / accepts vouchers",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2078975, 43.6396582],
            },
            properties: {
              name: "Harrison Hills",
              address: "2260 Harrison Blvd, Boise, ID",
              phone: "208-342-4716",
              units: 36,
              category: "Private Section-8",
              notes: "Project-based assisted / accepts vouchers",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2053976, 43.6169276],
            },
            properties: {
              name: "Idanha Apartments",
              address: "928 W Main St, Boise, ID",
              phone: "208-345-3221",
              units: 39,
              category: "Private Section-8",
              notes: "Project-based assisted / accepts vouchers",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.247315, 43.650752] },
            properties: {
              name: "Samaritan Village",
              address: "3360 N Collister Dr, Boise, ID",
              phone: "208-342-3163",
              units: 100,
              category: "Private Section-8",
              notes: "Project-based assisted / accepts vouchers",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.1842986, 43.5879131],
            },
            properties: {
              name: "Treehouse Apartments",
              address: "280 W Boise Avenue, Boise, ID",
              phone: "208-383-9385",
              units: 25,
              category: "Private Section-8",
              notes: "Project-based assisted / accepts vouchers",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2443014, 43.5806628],
            },
            properties: {
              name: "Wildwood",
              address: "2403 S Orchard St, Boise, ID",
              phone: "208-342-1829",
              units: 40,
              category: "Private Section-8",
              notes: "Project-based assisted / accepts vouchers",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2467197, 43.6472875],
            },
            properties: {
              name: "Wylie Street Station",
              address: "4683 Wylie Lane, Boise, ID",
              phone: "208-344-5824",
              units: 40,
              category: "Private Section-8",
              notes: "Project-based assisted / accepts vouchers",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2141654, 43.6155713],
            },
            properties: {
              name: "River of Life Men's Shelter",
              address: "575 S 13th St, Boise, ID",
              phone: "208-389-9840",
              units: 250,
              category: "Flop Houses",
              notes: "Boise Rescue Mission - men",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2083365, 43.6218832],
            },
            properties: {
              name: "City Light Home for Women & Children",
              address: "1404 W Jefferson St, Boise, ID",
              phone: "208-368-9901",
              units: 150,
              category: "Flop Houses",
              notes: "Boise Rescue Mission - women & children",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.2420063, 43.645331] },
            properties: {
              name: "Interfaith Sanctuary",
              address: "4306 W State St, Boise, ID",
              phone: "208-343-2630",
              units: 180,
              category: "Flop Houses",
              notes: "24-hour emergency shelter",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2161203, 43.6183757],
            },
            properties: {
              name: "Corpus Commons",
              address: "525 S Americana Blvd, Boise, ID",
              phone: "208-426-0039",
              units: 0,
              category: "Flop Houses",
              notes: "Day shelter",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2725518, 43.6230028],
            },
            properties: {
              name: "Hays House for Youth",
              address: "7221 Poplar St, Boise, ID",
              phone: "208-322-2308",
              units: 15,
              category: "Flop Houses",
              notes: "Youth 9-17",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2141654, 43.6155713],
            },
            properties: {
              name: "River of Life Meals",
              address: "575 S 13th St, Boise, ID",
              phone: "208-389-9840",
              units: 0,
              category: "Soup Kitchens",
              notes: "Daily meals",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2083365, 43.6218832],
            },
            properties: {
              name: "City Light Meals",
              address: "1404 W Jefferson St, Boise, ID",
              phone: "208-368-9901",
              units: 0,
              category: "Soup Kitchens",
              notes: "Meals",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2161203, 43.6183757],
            },
            properties: {
              name: "Corpus Commons Meals",
              address: "525 S Americana Blvd, Boise, ID",
              phone: "208-426-0039",
              units: 0,
              category: "Soup Kitchens",
              notes: "Breakfast & lunch",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.1973487, 43.621211] },
            properties: {
              name: "Immanuel Lutheran Meal",
              address: "707 W Fort St, Boise, ID",
              phone: "208-344-3011",
              units: 0,
              category: "Soup Kitchens",
              notes: "Tuesday community meal",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2020798, 43.6198413],
            },
            properties: {
              name: "First Presbyterian / Friendship Food",
              address: "950 W State St, Boise, ID",
              phone: "208-345-3441",
              units: 0,
              category: "Soup Kitchens",
              notes: "Meals & pantry",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2721191, 43.6030522],
            },
            properties: {
              name: "International Rescue Committee (IRC) Boise",
              address: "7285 W Franklin Road, Boise, ID",
              phone: "208-344-1792",
              units: 0,
              category: "NGO HQ",
              notes: "Refugee resettlement agency",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2240703, 43.5731095],
            },
            properties: {
              name: "Agency for New Americans / Idaho Office for Refugees",
              address: "3501 W Elder St, Boise, ID",
              phone: "208-338-0033",
              units: 0,
              category: "NGO HQ",
              notes: "Resettlement + state refugee office",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2444073, 43.6482054],
            },
            properties: {
              name: "Glocal Community Partners",
              address: "4444 W Taft St, Boise, ID",
              phone: "208-859-8563",
              units: 0,
              category: "NGO HQ",
              notes: "Mobilizes churches for refugee support",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.271374, 43.6040116] },
            properties: {
              name: "Catholic Charities of Idaho",
              address: "7201 W Franklin Rd, Boise, ID",
              phone: "208-345-6031",
              units: 0,
              category: "NGO HQ",
              notes: "Immigration legal services",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2028652, 43.6227128],
            },
            properties: {
              name: "Cathedral of the Rockies / First UMC",
              address: "717 N 11th St, Boise, ID",
              phone: "208-343-7511",
              units: 0,
              category: "Misguided Faith",
              notes: "Refugee assistance program, welcome signs",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2764042, 43.6031401],
            },
            properties: {
              name: "Calvary Chapel Boise",
              address: "123 Auto Drive, Boise, ID",
              phone: "208-321-7440",
              units: 0,
              category: "Misguided Faith",
              notes: "Swahili/French services, African Fellowship",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2540433, 43.6095639],
            },
            properties: {
              name: "Oasis Seventh Day Adventist",
              address: "501 N Curtis Rd, Boise, ID",
              phone: "",
              units: 0,
              category: "Misguided Faith",
              notes: "Kinyarwanda services for Congolese/Rwandan refugees",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2889815, 43.6327159],
            },
            properties: {
              name: "Hillview United Methodist",
              address: "8525 W Ustick Rd, Boise, ID",
              phone: "",
              units: 0,
              category: "Misguided Faith",
              notes: "Refugee community garden",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.2019755, 43.6299905],
            },
            properties: {
              name: "Hyde Park Mennonite Fellowship",
              address: "1520 N 12th St, Boise, ID",
              phone: "208-336-9872",
              units: 0,
              category: "Misguided Faith",
              notes: "Welcome signs, refugee support",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.274997, 43.6306795] },
            properties: {
              name: "Mountain View Church of the Brethren",
              address: "2823 N Cole Rd, Boise, ID",
              phone: "",
              units: 0,
              category: "Misguided Faith",
              notes: "Proposed housing for at-risk men",
            },
          },
          {
            type: "Feature",
            geometry: {
              type: "Point",
              coordinates: [-116.1946012, 43.6078846],
            },
            properties: {
              name: "Discovery Church",
              address: "Boise, ID",
              phone: "",
              units: 0,
              category: "Misguided Faith",
              notes: "Refugee ministry (approx)",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.2005, 43.6128] },
            properties: {
              name: "12th & River Senior (Mercy Housing)",
              address: "514 S 12th St, Boise, ID",
              phone: "208-514-1602",
              units: 41,
              category: "NGO Section-8",
              notes:
                "Nonprofit-managed senior housing, Section 202 / LIHTC, 41 assisted units",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.241, 43.648] },
            properties: {
              name: "Sycamore Commons (LEAP Housing)",
              address: "3115 N Sycamore Dr, Boise, ID",
              phone: "208-649-1528",
              units: 53,
              category: "NGO Section-8",
              notes:
                "LEAP Housing senior affordable (55+), former nursing home, phase 1 open 2026",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.25, 43.655] },
            properties: {
              name: "Taft Homes (LEAP + Collister UMC)",
              address: "W Taft St near 36th, Boise, ID",
              phone: "",
              units: 2,
              category: "NGO Section-8",
              notes:
                "2 homes on church land leased to LEAP for 30% AMI households",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.202, 43.622] },
            properties: {
              name: "Women's & Children's Alliance",
              address: "720 W Washington St, Boise, ID",
              units: 50,
              category: "Flop Houses",
              notes: "Domestic violence focus. ~50 beds.",
              phone: "",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.21, 43.605] },
            properties: {
              name: "Feeding Our Friends",
              address: "Ann Morrison Park, Boise, ID",
              units: 0,
              category: "Soup Kitchens",
              notes: "Saturdays ~4-5pm",
              phone: "",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.225, 43.605] },
            properties: {
              name: "Oasis Seventh Day Adventist Church",
              address: "501 N Curtis Rd, Boise, ID",
              units: 0,
              category: "Misguided Faith",
              notes: "Serves Congolese/Rwandan refugees; Kinyarwanda services.",
              phone: "",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.24, 43.655] },
            properties: {
              name: "Vineyard Boise",
              address: "4950 N Bradley St, Garden City, ID",
              units: 0,
              category: "Misguided Faith",
              notes: "Serves Burmese/Karen refugees with translated services.",
              phone: "",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.23, 43.585] },
            properties: {
              name: "Whitney United Methodist Church",
              address: "3315 W Overland Rd, Boise, ID",
              units: 0,
              category: "Misguided Faith",
              notes: "Saturday sack lunches and monthly community dinner.",
              phone: "",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.2015, 43.6165] },
            properties: {
              name: "TANTA Inc",
              address: "413 W Idaho St Ste 302, Boise, ID",
              units: 0,
              category: "NGO HQ",
              notes:
                "Supports wellbeing, safety, and self-sufficiency of refugee/immigrant women and girls. Youth mentoring with IOR. Founded 2022 by Rama Deen. HHS subgrant $324k (2024).",
              phone: "",
            },
          },
          {
            type: "Feature",
            geometry: { type: "Point", coordinates: [-116.565, 43.582] },
            properties: {
              name: "Ukrainian Welcome Center",
              address: "3904 E Flamingo Ave Ste 200, Nampa, ID",
              units: 0,
              category: "NGO HQ",
              notes:
                "Served Ukrainian arrivals 2022\u20132025. Physical doors closed Sept 2025 due to reduced demand. HHS subgrant $130k (2023). Listed Boise address was 3221 S Heritage Ave.",
              phone: "",
            },
          },
        ],
      };

      const colors = {
        "Boise City Section-8": "#e53935",
        "Private Section-8": "#212121",
        "NGO Section-8": "#fdd835",
        "Flop Houses": "#fb8c00",
        "Soup Kitchens": "#8e24aa",
        "NGO HQ": "#008000",
        "Misguided Faith": "#454B1B",
      };

      const crimeColors = {
        Violent: "#c00",
        Property: "#ff8c00",
        Other: "#666",
      };

      function sizeForUnits(units) {
        const u = units || 5;
        return Math.min(26, Math.max(7, 5 + Math.sqrt(u) * 1.5));
      }

      function makeIcon(color, units) {
        const r = sizeForUnits(units);
        return L.divIcon({
          className: "custom-marker",
          html: `<div style="background:${color}; width:${r}px; height:${r}px; border-radius:50%; border:2px solid #fff; box-shadow:0 0 2px #333;"></div>`,
          iconSize: [r, r],
          iconAnchor: [r / 2, r / 2],
          popupAnchor: [0, -r / 2],
        });
      }

      function classifyCrime(p) {
        const cat = (p.Crime_Against_Category || "").toLowerCase();
        const nibr = (p.NIBRDesc || p.CATEGORY || "").toLowerCase();
        if (
          cat.includes("person") ||
          /assault|robbery|homicide|sex|rape/.test(nibr)
        )
          return "Violent";
        if (
          cat.includes("property") ||
          /theft|burglary|vandal|larceny|stolen|destruction/.test(nibr)
        )
          return "Property";
        return "Other";
      }

      const isMobile = window.innerWidth <= 768;
      const map = L.map("map").setView([43.615, -116.202], isMobile ? 11 : 12);

      const osm = L.tileLayer(
        "https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png",
        { attribution: "&copy; OpenStreetMap", maxZoom: 19 },
      );
      const esriImagery = L.tileLayer(
        "https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}",
        { attribution: "Tiles &copy; Esri", maxZoom: 19 },
      );
      const esriTopo = L.tileLayer(
        "https://server.arcgisonline.com/ArcGIS/rest/services/World_Topo_Map/MapServer/tile/{z}/{y}/{x}",
        { attribution: "Tiles &copy; Esri", maxZoom: 19 },
      );
      osm.addTo(map);

      const baseMaps = {
        OpenStreetMap: osm,
        "Esri Imagery": esriImagery,
        "Esri Topo": esriTopo,
      };

      const housingLayers = {};
      Object.keys(colors).forEach((c) => (housingLayers[c] = L.layerGroup()));

      const markerByName = {};

      function onEachFeature(feature, layer) {
        const p = feature.properties;
        const units = p.units ? ` · ${p.units} units/beds` : "";
        layer.bindPopup(
          `<b>${p.name}</b><br><i>${p.category}</i><br>${p.address}${units}<br>${p.notes || ""}`,
        );
        markerByName[p.name] = layer;
      }

      geojsonData.features.forEach((f) => {
        const cat = f.properties.category;
        const units = f.properties.units || 0;
        const marker = L.geoJSON(f, {
          pointToLayer: (feat, latlng) =>
            L.marker(latlng, { icon: makeIcon(colors[cat] || "#888", units) }),
          onEachFeature: onEachFeature,
        });
        if (housingLayers[cat]) housingLayers[cat].addLayer(marker);
      });
      Object.values(housingLayers).forEach((lg) => lg.addTo(map));

      const crimeLayers = {
        Violent: L.layerGroup(),
        Property: L.layerGroup(),
        Other: L.layerGroup(),
      };

      const groupedOverlays = {
        Housing: {
          "Boise City Section-8": housingLayers["Boise City Section-8"],
          "Private Section-8": housingLayers["Private Section-8"],
          "NGO Section-8": housingLayers["NGO Section-8"],
          "Flop Houses": housingLayers["Flop Houses"],
          "Soup Kitchens": housingLayers["Soup Kitchens"],
          "NGO HQ": housingLayers["NGO HQ"],
          "Misguided Faith": housingLayers["Misguided Faith"],
        },
        Crime: {
          Violent: crimeLayers["Violent"],
          Property: crimeLayers["Property"],
          Other: crimeLayers["Other"],
        },
      };

      L.control
        .groupedLayers(baseMaps, groupedOverlays, { collapsed: isMobile })
        .addTo(map);

      const totals = {};
      Object.keys(colors).forEach((c) => (totals[c] = 0));
      geojsonData.features.forEach((f) => {
        const c = f.properties.category;
        const u = f.properties.units || 0;
        if (c === "Soup Kitchens" || c === "NGO HQ" || c === "Misguided Faith")
          totals[c]++;
        else totals[c] += u;
      });

      document.getElementById("legend").innerHTML = `
        <span class="legend-dot" style="background:#e53935"></span> Boise City Section-8 (${totals["Boise City Section-8"]} units)<br>
        <span class="legend-dot" style="background:#212121"></span> Private Section-8 (${totals["Private Section-8"]} units)<br>
        <span class="legend-dot" style="background:#fdd835"></span> NGO Section-8 (${totals["NGO Section-8"]} units)<br>
        <span class="legend-dot" style="background:#fb8c00"></span> Flop Houses (${totals["Flop Houses"]} beds)<br>
        <span class="legend-dot" style="background:#8e24aa"></span> Soup Kitchens (${totals["Soup Kitchens"]})<br>
        <span class="legend-dot" style="background:#008000"></span> NGO HQ (${totals["NGO HQ"]})<br>
        <span class="legend-dot" style="background:#454B1B"></span> Misguided Faith (${totals["Misguided Faith"]})<br>
        <span class="legend-dot" style="background:rgba(200,0,0,0.5)"></span> Violent · 
        <span class="legend-dot" style="background:rgba(255,140,0,0.5)"></span> Property · 
        <span class="legend-dot" style="background:rgba(100,100,100,0.5)"></span> Other
      `;

      const listEl = document.getElementById("list");
      const byGroup = {};
      geojsonData.features.forEach((f) => {
        const g = f.properties.category;
        if (!byGroup[g]) byGroup[g] = [];
        byGroup[g].push(f);
      });

      let first = true;
      Object.keys(colors).forEach((groupName) => {
        const items = byGroup[groupName] || [];
        if (!items.length) return;
        const header = document.createElement("div");
        header.className = "group-header";
        let label = groupName;
        if (
          groupName === "Soup Kitchens" ||
          groupName === "NGO HQ" ||
          groupName === "Misguided Faith"
        )
          label += ` (${items.length})`;
        else label += ` (${totals[groupName]} units/beds)`;
        header.textContent = label;

        const itemsDiv = document.createElement("div");
        itemsDiv.className = "group-items";
        if (first) {
          header.classList.add("open");
          itemsDiv.classList.add("open");
          first = false;
        }
        header.onclick = () => {
          header.classList.toggle("open");
          itemsDiv.classList.toggle("open");
        };

        listEl.appendChild(header);
        listEl.appendChild(itemsDiv);

        items.sort(
          (a, b) => (b.properties.units || 0) - (a.properties.units || 0),
        );
        items.forEach((f) => {
          const p = f.properties;
          const div = document.createElement("div");
          div.className = "item";
          let side = p.address;
          if (p.units) side += ` (${p.units} units)`;
          div.innerHTML = `<strong>${p.name}</strong>${side}`;
          div.onclick = (e) => {
            e.stopPropagation();
            const coords = f.geometry.coordinates;
            map.setView([coords[1], coords[0]], 16);
            const lyr = markerByName[p.name];
            if (lyr && lyr.getLayers) lyr.getLayers()[0].openPopup();
          };
          itemsDiv.appendChild(div);
        });
      });

      fetch("crime.php")
        .then((r) => r.json())
        .then((data) => {
          (data.features || []).forEach((f) => {
            const coords = f.geometry.coordinates;
            const latlng = [coords[1], coords[0]];
            const p = f.properties || {};
            const typ = classifyCrime(p);
            const color = crimeColors[typ] || "#666";
            const circle = L.circle(latlng, {
              radius: 350,
              color: color,
              weight: 0,
              fillColor: color,
              fillOpacity: 0.6,
              interactive: true,
            });
            const offense = p.NIBRDesc || p.CATEGORY || "Unknown";
            const date = p.ReportedDate
              ? new Date(p.ReportedDate).toISOString().slice(0, 10)
              : "";
            circle.bindPopup(
              `<b>${offense}</b><br><i>${typ}</i><br>${date} · ${p.AGENCY || ""}<br>${p.Address || ""}, ${p.City || ""}`,
            );
            if (crimeLayers[typ]) crimeLayers[typ].addLayer(circle);
          });
        })
        .catch((err) => console.warn("Crime data failed to load", err));

      setTimeout(() => map.invalidateSize(), 200);
      window.addEventListener("resize", () => map.invalidateSize());
    </script>
  </body>
</html>
