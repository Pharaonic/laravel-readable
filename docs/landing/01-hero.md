---
view: components.packages.package-hero
badges:
  - label: Laravel Package
    color: blue
  - label: "{package.latestVersionLabel}"
    color: green
  - label: "{package.license} License"
    color: purple
  - label: "{package.downloadsShort}+ downloads"
    color: blue
  - label: AI Ready · Laravel Boost
    color: violet
eyebrow: "{package.name}"
title: Raw values,
highlight: human words
buttons:
  - label: View Full Documentation
    href: "{card.docsUrl}"
    style: primary
    icon: arrow-right
  - label: View on GitHub
    href: "{package.githubUrl}"
    style: ghost
    external: true
install: "{card.install}"
labels:
  copy: Copy
  copied: Copied!
---

Readable numbers, dates and sizes in Laravel, zero setup. Print `77.7K`, `1.5 KB` or `3 months 29 minutes` with `@readableCompactNumber`, `@readableFileSize` and `@readableDuration`. It is AI ready: `php artisan boost:install` teaches your coding agent every formatter through Laravel Boost.
