# TRT தமிழ் ஒலி (TRT Tamil Olli)

WordPress news theme, plus a standalone preview that needs only PHP 7.4+.

## Preview without WordPress

```bash
php -S localhost:8000 index.php
```

Open http://localhost:8000. The preview shows the demo articles in `inc/demo-data.php`.

## Run on WordPress

1. Put `index.php` and `wp-content/themes/trt-tamil-olli` in the WordPress folder. `index.php` starts WordPress when core is installed beside it, and the preview when it is not.
2. Activate **TRT Tamil Olli** under Appearance > Themes.
3. Open **Appearance > TRT Setup** and choose *Create categories and pages*. Sites that ran version 1 can also trash its demo articles there.
4. Under **Appearance > Customize > TRT: Social & contact**, add your social links and the contact form's recipient.
5. Add ads under **Appearance > Widgets**. Empty ad positions show nothing to readers.

## Publishing

| To do this | Do this in the post editor |
| --- | --- |
| Lead the front page | Mark the post as sticky |
| Show in the breaking news bar for 48 hours | Tick *Breaking news* |
| Show an image on cards and when shared | Set a featured image |

## REST API

Base: `/wp-json/trt/v1`

`/home`, `/breaking-news`, `/latest-news`, `/trending`, `/category/{slug}`, `/search?s=`

List endpoints accept `page` and `per_page` (max 50). Add `content=0` to leave out article bodies.

## Deploying

Copy `.vscode/sftp.example.json` to `.vscode/sftp.json` and fill in your details. That file is ignored by git: never commit credentials.

## Importing news from another WordPress site

Under **Posts > News Import**, enter the source site's address and choose *Import now*, or turn on the 15-minute check. For a large archive, run `wp trt-import` on the server.

- Imported stories are ordinary posts. Write your own under Posts > Add New; both appear together.
- Matching sections use the theme's categories. Others are created with their original name and parent.
- Changes at the source are copied, except to stories you edited or trashed here. Stories deleted at the source stay here.
- Featured images are copied. Images inside articles still load from the source site.
