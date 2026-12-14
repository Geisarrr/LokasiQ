import datetime
import json
import pathlib
import urllib.parse
import urllib.request

ROOT = pathlib.Path(__file__).resolve().parents[1]
public = ROOT / 'public'
(public / 'vendor').mkdir(parents=True, exist_ok=True)
(public / 'data').mkdir(parents=True, exist_ok=True)
for name in ['leaflet.js', 'leaflet.css', 'LICENSE']:
    suffix = 'LICENSE' if name == 'LICENSE' else 'dist/' + name
    with urllib.request.urlopen('https://unpkg.com/leaflet@1.9.4/' + suffix, timeout=30) as response:
        content = response.read()
    (public / 'vendor' / name).write_bytes(content)
    print(name, len(content))

centres = [(-6.2443, 106.7981), (-6.2732, 106.8062), (-6.2297, 106.8564)]
parts = []
for lat, lon in centres:
    for key, values in [('amenity', 'cafe|restaurant|fast_food|university|college|school|parking|bus_station'), ('railway', 'station|halt'), ('highway', 'bus_stop'), ('public_transport', 'station|platform'), ('office', '.*')]:
        parts.append(f'nwr(around:1300,{lat},{lon})["{key}"~"^({values})$"];')
query = '[out:json][timeout:45];(' + ''.join(parts) + ');out center meta;'
request = urllib.request.Request('https://overpass.private.coffee/api/interpreter', data=urllib.parse.urlencode({'data': query}).encode(), headers={'User-Agent': 'LokasiQ/0.1 private portfolio prototype'})
with urllib.request.urlopen(request, timeout=60) as response:
    data = json.load(response)
if data.get('remark'):
    raise RuntimeError(data['remark'])
result = {'source': 'OpenStreetMap', 'license': 'ODbL-1.0', 'retrievedAt': datetime.datetime.now(datetime.timezone.utc).isoformat(), 'osmTimestamp': data.get('osm3s', {}).get('timestamp_osm_base'), 'areas': [{'lat': a, 'lon': b, 'radius': 1300} for a, b in centres], 'elements': data['elements']}
(public / 'data' / 'jakarta-selatan.json').write_text(json.dumps(result, ensure_ascii=False))
print('Snapshot tersimpan:', len(data['elements']), 'objek OpenStreetMap')
