SUBIC NOW  ·  v1.1  ·  2 December 2026
=======================================

A small PHP site (no database) listing new and favourite cafes, restaurants,
places to visit and events around Subic Bay, Olongapo, Barretto and Zambales.
Same colours and fonts as subic.com.

DEPLOYING
---------
This site deploys itself from GitHub (gtp-dev2025/subic-now-data). Any change
pushed to the repo is uploaded to the server by FTP within a minute or two.
See the repo's README for the three FTP secrets it needs. Needs PHP 7.4+.
Settings live in config.php in the repo; server-only settings (like a secret
API_TOKEN) go in config.local.php on the server, which deploys never touch.

PAGES
-----
index.php            Home: new places, upcoming events, favourites
eat-and-drink.php    All cafes, restaurants and bars, filter by area
places-to-visit.php  Beaches, parks, trails, filter by area
stay.php             Stay & Book: the 10 GoTo hotels from subic.com, live booking
events.php           Upcoming events (past ones hide themselves)
whats-new.php        Change log

STAY & BOOK
-----------
Works exactly like subic.com's stay pages: each "Book now" posts the hotel's
GoTo ID and the chosen dates to https://goto.plus/booking/. Hotels live in the
"stays" section of places.json (goto_id = the hotel's GoTo/occupancy.plus ID).
To add a hotel, copy an entry and change goto_id, name, area, address,
price_from, blurb and image. The scheduled updates never touch "stays".

AUTOMATIC UPDATES (instead of uploading by hand)
------------------------------------------------
Two ways in, set in config.php. Both check the file before installing it and
keep the old version in data/backup/.

 PULL  Set DATA_REMOTE_URL to a published copy of places.json. The site checks
       it every SYNC_EVERY_HOURS and installs it if the version number is higher.
       No cron job needed.

 PUSH  Set API_TOKEN to a long random string (32+ characters), then:
         curl -X POST https://YOURSITE/api/update.php \
              -H "Authorization: Bearer YOUR_TOKEN" --data-binary @places.json
       GET https://YOURSITE/api/update.php shows the live version.
       POST .../api/update.php?pull=1 (with the token) forces an immediate pull.

The data/ folder must be writable by PHP (755 or 775 usually works on cPanel).
Results are logged to data/sync.log.

SCHEDULED UPDATES (manual fallback)
---------------------------------
All content lives in ONE file: data/places.json
After each update you'll receive a new places.json plus a short list of what changed.
Upload it over the old data/places.json. That's the whole update.

"New" badges turn off by themselves 90 days after a place is added
(change NEW_BADGE_DAYS in config.php).

ADDING PHOTOS (WITH CREDIT)
---------------------------
Put the photo in site/img/ in the repo (landscape, about 1280x800), then set
these two fields on the place in places.json:
  "image": "img/hellships.jpg",
  "image_credit": {
    "author": "Juan dela Cruz",
    "url": "https://commons.wikimedia.org/wiki/File:....jpg",
    "license": "CC BY-SA 4.0",
    "license_url": "https://creativecommons.org/licenses/by-sa/4.0/"
  }
The card then shows "Photo: Juan dela Cruz / CC BY-SA 4.0" under the image.
For a venue's own photo: author = the venue's name, url = its Facebook page,
license = "Used with permission".
Only use photos that are your own, freely licensed (e.g. Wikimedia Commons),
or that the owner has said yes to. A credit line alone is not permission.

EDITING BY HAND
---------------
places.json is plain text. Each place has: name, kind ("eat" or "visit"),
type, area, address, hours, blurb, tags, opened, added, is_new, image.
To hide a closed place without deleting it, add  "status": "closed"
Check the file still parses at https://jsonlint.com before uploading.
