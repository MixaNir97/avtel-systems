# SEO implementation

## Canonical pages and search intent

The keyword column records the page's content focus, not a recommendation to add a `meta keywords` tag. The canonical URL for each page is its own URL in the table.

| Route | Search intent / keyword focus | Title | Meta description | Structured data |
| --- | --- | --- | --- | --- |
| `/` | BOS-Objektfunk, HF-Messtechnik, München | BOS-Objektfunk & HF-Messtechnik München \| AVTEL Systems | AVTEL Systems führt BOS-Funkfeldmessungen, HF-Messtechnik und Wartung von Objektfunkanlagen durch. Deutschlandweit tätig – mit Sitz in München. | `ProfessionalService` |
| `/bos-objektfunk/` | BOS in-building radio, TETRA, planning, maintenance | BOS-Objektfunk – Messung, Planung & Wartung \| AVTEL Systems | Unabhängige technische Unterstützung für BOS-Objektfunkanlagen: TETRA TMO/DMO-Funkfeldmessungen, Planung, Bestandsbewertung und Wartung. | `Service`, `BreadcrumbList` |
| `/bos-objektfunk/funkfeldmessungen/` | BOS TMO/DMO radio coverage measurements, DIN 14024 | BOS-Funkfeldmessungen TMO/DMO nach DIN 14024 \| AVTEL Systems | Erforderlichkeits-, Gebäude- und Abnahmemessungen für BOS-Objektfunkanlagen: TETRA TMO/DMO-Messpunkte, technische Bewertung und Messbericht. | `Service`, `BreadcrumbList` |
| `/bos-objektfunk/planung/` | BOS radio planning, project stages, technical coordination | BOS-Objektfunk Planung und Projektablauf \| AVTEL Systems | Technische BOS-Objektfunkplanung und Projektbegleitung: von der Funkfeldmessung und Konzeptabstimmung über HF-Auslegung bis zu Nachweis und Abnahme. | `Service`, `BreadcrumbList` |
| `/bos-objektfunk/wartung/` | BOS radio system maintenance, DIN 14024-1 | Wartung von BOS-Objektfunkanlagen nach DIN 14024-1 \| AVTEL Systems | Wartung und technische Zustandsprüfung digitaler BOS-Objektfunkanlagen nach DIN 14024-1: Funktionsprüfung, HF-Messungen, Fehlerdiagnose und Dokumentation. | `Service`, `BreadcrumbList` |
| `/mobilfunk/` | Mobile network RF testing, DTF, PIM, VSWR | Mobilfunk & HF-Messtechnik – DTF, PIM, VSWR \| AVTEL Systems | HF-Prüfungen an Mobilfunk- und Inhouse-Antennensystemen: DTF, Return Loss, VSWR und projektbezogene PIM-Messungen mit technischer Auswertung. | `Service`, `BreadcrumbList` |
| `/mobilfunk/pim-messung/` | PIM measurements on indoor mobile networks | PIM-Messung an Mobilfunkanlagen \| AVTEL Systems | Projektbezogene PIM-Messungen an Indoor-Mobilfunkanlagen: Prüfung von Antennen- und Verteilnetzen, Lokalisierung auffälliger Verbindungen und Messbericht. | `Service`, `BreadcrumbList` |
| `/mobilfunk/dtf-return-loss-vswr/` | DTF, Return Loss, VSWR, antenna and cable tests | DTF, Return Loss & VSWR Messungen \| AVTEL Systems | DTF-, Return-Loss- und VSWR-Messungen an Mobilfunk-Antennen- und HF-Kabelsystemen: Fehlerlokalisierung, Kontrollmessungen und technische Dokumentation. | `Service`, `BreadcrumbList` |
| `/objektbegehungen/` | BOS system site surveys, equipment and cable-route surveys | Technische Objektbegehungen und Bestandsaufnahmen \| AVTEL Systems | Technische Objektbegehungen für BOS- und Antennensysteme: Unterlagenprüfung, Aufnahme von Systemtechnik, Antennenstandorten, Kabelwegen und Fotodokumentation. | `Service`, `BreadcrumbList` |
| `/projektunterstuetzung/` | Independent technical support for engineering firms and integrators | Technische Projektunterstützung für BOS und Mobilfunk \| AVTEL Systems | Technische Projektunterstützung für Ingenieurbüros und Systemintegratoren: Messungen, HF-Analyse, Dokumentation und klar abgegrenzte Arbeitspakete. | `Service`, `BreadcrumbList` |
| `/referenzen/` | BOS radio and mobile-network measurement project examples | Referenzen: BOS-Objektfunk und Mobilfunkmessungen \| AVTEL Systems | Ausgewählte Projekte von AVTEL Systems: BOS-Funkfeldmessungen in München, HF-Kabelmessungen in Leverkusen und PIM-Messungen in Bad Friedrichshall. | `BreadcrumbList` |
| `/ueber-mich/` | Aleksei Shcherbakov, communications engineering, RF experience | Aleksei Shcherbakov – Nachrichtentechnik \| AVTEL Systems | Lernen Sie Aleksei Shcherbakov kennen: Ingenieur für Nachrichtentechnik mit rund 30 Jahren Praxis in Funk-, HF- und Telekommunikationstechnik. | `AboutPage`, `Person`, `BreadcrumbList` |
| `/kontakt/` | AVTEL Systems project enquiry and contact | Kontakt und Projektanfrage \| AVTEL Systems | Kontaktieren Sie AVTEL Systems zu BOS-Objektfunk, Mobilfunk- und HF-Messungen sowie technischer Projektunterstützung. Sitz in München, deutschlandweit tätig. | `BreadcrumbList` |

Every indexable page has one H1 and a unique title, description, self-referencing canonical URL, and Open Graph URL. Canonicals use `https://avtel-systems.de/` and directory routes with trailing slashes.

## Crawl and staging behavior

- `sitemap.xml` lists only canonical indexable pages; it excludes legal notices, privacy policy and legacy `.html` URLs.
- `robots.txt` allows crawling and advertises the production sitemap.
- On `mixanir97.github.io`, each page sets the GitHub Pages project base path and adds `noindex,nofollow`; production canonical URLs remain unchanged.
- Legacy directory routes are noindex compatibility redirects: `/leistungen/` to `/bos-objektfunk/`; `/wartung/` to `/bos-objektfunk/wartung/`; `/projektablauf/` to `/bos-objektfunk/planung/`. The redundant root-level `.html` redirect files have been removed.
- Legal pages remain available but are marked `noindex,follow`.
- The English overview is temporarily disabled: it is excluded from navigation and the sitemap, has no `hreflang` declaration, and is marked `noindex,nofollow`.

## Manual production checks

1. Confirm the production host serves each directory route and redirects HTTP, `www`, and non-trailing-slash variants consistently to the chosen HTTPS canonical host and URL.
2. Verify the PHP contact endpoint and SMTP configuration on the PHP-capable production host. GitHub Pages does not execute PHP; do not treat a staging form submission as successful without testing it on the production-equivalent backend.
3. Submit `sitemap.xml` in Google Search Console and inspect representative pages with URL Inspection after deployment.
4. Validate structured data with Google's Rich Results Test and monitor indexing, crawl errors and Core Web Vitals in Search Console.
5. Before re-enabling the English overview, verify its translations, navigation, canonical metadata, and sitemap configuration.
