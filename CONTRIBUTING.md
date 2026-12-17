# CONTRIBUTING

first of all read /seychelles-hub/CONTRIBUTING.md

if you're insane like i am and love roads and know how to code please follow this quick easy tutorial

for mapping:

1. open [Google Maps](maps.google.com)
2. go to road you want to map
3. find out whether route is marked north/south or east/west
4. go to southernmost/westernmost point of route and right click and select "measure distance"
5. follow road along eastbound/northbound route (in case of multi-lane roads with dividers)
6. stop at every intersection with a numbered route
7. zoom out and log mile distance and kilometer distance rounded to nearest hundredth
8. follow the [table template](./static/table.php)
9. for partial intersections, directions have a priority of southbound, then northbound, then westbound, then eastbound. see [samples.txt](./samples.txt) for samples
10. for directions, sign bound before road name if the road intersects that bound only, after road name if the road name changes based on intersection direction, and after the zip code if there are multiple roads at this intersection.see [samples.txt](./samples.txt) for samples
11. for notes, the order is start route, exits, start state, start county, start concurrency. see [samples.txt](./samples.txt) for samples.
12. for concurrencies, roads have a priority of interstates, then united states highways, then state highways, than county/secondary routes. see [samples.txt](./samples.txt) for samples
13. for alternate routes, the format is state - type - number - alt - count(y/ies). alternate routes across state lines have different ids. see [samples.txt](./samples.txt) for samples

for images:

1. use /roads/img/(file)_blank
2. make sure the image height is 1536px
3. interstate shield: FHWASeriesD 900pt #ffffff
4. auxiliary interstate shield: FHWASeriesD (number) 787pt #ffffff (state) 112pt #ffffff
5. us highway shield: FHWASeriesD 900pt #000000
6. most other state highway shields: FHWASeriesC 900pt #000000
7. MD state highways: FHWASeriesD 787pt #000000
8. county route pentagon shield: (number) FHWASeriesC 675pt #f7d117 (text) FHWASeriesD 168pt #f7d117
9. KY/IA secondary routes (1000+): FHWASeriesB 900pt #000000
10. NY Monroe county routes: FHWASeriesD 337pt #ffffff

thank u

also add roads youd like to see to roads.txt
