# GeoSinc Website

This repository is the starting point for the **GeoSinc** neighbourhood‑based page hosting platform. It is built with PHP, Bootstrap, HTML, CSS, and JavaScript and is intended to run on cPanel or a local XAMPP/AMP stack.

## Goals

* Provide a landing page that highlights features such as neighborhoods, user pages, hit counters, guestbooks, forums, file/media uploads, and more.
* Users can register, log in, and create their own subpages under a neighbourhood slug.
* URLs are structured like `/pages/NEIGHBOURHOODNAME/USERNAME` or `/pages/NEIGHBOURHOODNAME/####ADDRESS`.
* Optional premium feature: connect to a custom domain.
* Support account features: mailing lists, messaging, forum boards, resource sharing, comments, likes, and customizable intake forms.
* Design will be responsive for both desktop and mobile via Bootstrap.

## Current Status

A basic scaffolding exists with routing, header/footer templates, config, and placeholder pages. There is no business logic implemented yet.

## Directory Structure

```
/geosinc
├── includes        # shared PHP includes (config, helpers, templates)
├── public          # document root for the webserver
│   ├── assets      # CSS/JS/images
│   ├── auth        # login/register handlers
│   ├── pages       # content pages (home, 404, dynamic page loader)
│   └── index.php   # front controller and router
└── README.md
```

## Setup

1. Copy the contents of `public/` to your webroot on cPanel or XAMPP (e.g. `public_html/`).
2. Ensure `.htaccess` is enabled and `mod_rewrite` is available for friendly URLs.
3. Create a MySQL database and update `includes/config.php` with credentials.  
   You can use the provided `database/schema.sql` to create the required tables:  
   ```sql
   mysql -u root -p geosinc < database/schema.sql
   ```
4. Adjust file permissions as necessary and point your browser to the site to see the landing page.

Once the database is in place you can register an account, create neighbourhoods under **/neighborhoods**, and start adding pages within each neighbourhood via the **Create New Page** button or by navigating to `/pages/{neighborhood}/new`.

## Next Steps (ordered)

The development will proceed in a series of milestones. Below is the recommended order of work so each layer can build on the previous one:

1. **Authentication & user accounts** – registration, login/logout, session handling, account profiles. (✅ implemented)
2. **Database schema & migrations** – define tables for users, neighbourhoods, pages, hits, guestbooks, etc. (✅ schema file added)
3. **Neighborhood & page management** – allow users to create neighbourhoods and pages under them, save content, slug routing. (✅ partially implemented)
4. **Public page display & editing** – WYSIWYG editor or raw HTML/PHP upload, page builder tools and templates. (✅ basic inline editing form)
5. **Hit counters & guestbooks** – record views, display counters, guestbook entries, public hall of fame list. (✅ implemented)
6. **Commenting, likes, sharing** – enable visitors to interact with pages with comments, reply threads, like buttons, social sharing shortcuts. (✅ basic comments/likes/share added)
7. **Messaging & forums** – private messages between users, neighbourhood-specific message boards, clubs/communities. (✅ initial implementation)
8. **File/media hosting** – allow images, documents, MIDI backgrounds, GIF collections with upload handling. (✅ implemented)

To add the uploads table run:
```sql
mysql -u root -p geosinc < database/schema.sql
```

Uploaded files live under `public/uploads/<neighborhood>/<page>/` and are accessible directly by URL.  Images are previewed automatically when viewing the page.  Owners can upload new files or see existing attachments from the page interface when they are logged in and viewing a page they created.

> ⚠️ **Note:** the `public/uploads/` directory should be writable by the web server. You may want to add it to `.gitignore` to avoid committing uploaded content.

To provide background music or GIF collections, users may embed `<audio>` or `<img>` tags referencing the `/uploads/...` URL, or simply store the media and link to it.
9. **Mailing lists & subscriptions** – fans can join mail lists, send newsletters, manage consent.
10. **Custom intake assessments & consent forms** – dynamic forms for onboarding or assessments, with storage and completion tracking.
11. **Administrative tools & analytics** – dashboard for site administrators, neighbourhood mods, hit statistics, user management.
12. **Custom domain support** – premium feature for mapping neighbourhood pages to external domains.
13. **Mobile UX enhancements & responsive tweaks** – ensure desktop/mobile layouts are polished.
14. **Automated tests & deployment scripts** – add PHPUnit tests, CI setup, deployment instructions for cPanel/XAMPP.

Each bullet will correspond to one or more development sprints; tackling them sequentially ensures a stable foundation.

## Notes

This is a long‑term project; the scaffold will evolve as features are added. Contributions and ideas are welcome.

Please make me a website, that  will host the content information below and also create a landing page, that will discuss and shre all the wonderful features and  public ways to see what new exciting pages have been created including top hit lists and searches


We nreeed to make sure this is compatible on our CPANEL,  and  localhost XAMPOP server, preferably with PHP, HTML, CSS, JS, AJAX and BOOTSTRAP and  please use PHP for the back end server communication, for this modern responsive (Desktoip and Mobile platform)


for our customers who sign upYour Website which will be hosted  on our domain   outsinc.ca/pages/NEIGHBOURHOODNAME/USERNMAME  or outsinc.ca/pages/NEIGHBOURHOODNAME/####ADDRESSSTREET or pay extra  to have it connect to your personal domain

"Accounts" for your fans/subscribers to join, mailist access,   messaging system, forum message board,  resource docuemnt sharing, comment, reply, like, share and all those lovely features, also including consent, ordering and completing custom intake assessment tools.


“Neighborhoods”
Instead of tidy URLs, you got an address in themed districts like:Your site felt like it lived somewhere. The internet had suburbs. Harm Reduction



Page Builder Tools
No coding wizardry required. GeoCities offered:
A basic WYSIWYG page editor
HTML/PHP/CSS/JS/BOOTSTRAP upload for those who spoke fluent <table>
Templates with background tiles that could hypnotize a hummingbird.  Template for account registration, signup, forgot password, messaging, calendar, tasks, inbox, consent, administration, analytics, profiles, chat rooms 


Guestbooks & Hit Counters
Essential 90s  till  most recent generational  décor:
Guestbooks so visitors could say “Cool page!!!1!”
Hit counters with spinning numbers proving your digital fame, and a public hall of fame, where people could brose by the hall of fame hit counter, sites wit hthe mot uniqure hits 
Form mail scripts for contact pages
Every refresh felt like applause.

Community & Clubs
Message boards

Themed communities
We bring your own webring energy
It wasn’t just pages. It was people stapling their ideas together with animated GIFs.

📁 File Hosting & Media
Image uploads
MIDI background music that auto-played whether you wanted it to or not
GIF collections that blinked like caffeinated fireflies









