=== RCVDA Apprenticeships ===
Contributors: RCVDA
Requires at least: 6.0
Tested up to: 6.6
Stable tag: 0.1.7
License: MIT

A living dashboard of the current apprenticeship picture across the five Tees Valley authorities.

== Description ==
Renders the current Tees Valley apprenticeship picture (2020/21 onward) via the [rcvda_apprenticeships]
shortcode: KPI tiles and hand-built SVG panels — starts, achievements and participation by borough;
the starts trend; starts per 1,000 residents; level, age and sex composition; an ethnicity and
sector-subject-area snapshot; a GSS-keyed per-head choropleth; and England / North East context
(achievement rate, levy split, provider type and vacancies). Tees Valley is shown by default.

Data is read live from the public open-data repo rcvda/tees-valley-apprenticeships over the jsDelivr
CDN, with a bundled copy inside the plugin as an automatic fallback. New DfE releases are folded into
that repo, so the dashboard stays current with no change to the site.

Borough identity colours come from rcvda-core's shared Tees Valley colour tokens (so the scale is
consistent estate-wide and tracks dark mode); non-identity series use the UK Government Analysis
Function accessible palette, and the choropleth uses a single-hue Analysis-Function grey sequential on
a fixed light map plate. No external JavaScript libraries.

== Shortcode ==
[rcvda_apprenticeships]                    — the current-system dashboard, live (2020/21 onward)
[rcvda_apprenticeships since="2019/20"]    — change the earliest year shown
[rcvda_apprenticeships source="bundled"]   — self-contained from the bundled copy
[rcvda_apprenticeships ref="v0.2.0"]       — pin live data to a specific git ref
[rcvda_apprenticeships title="none"]       — suppress the masthead heading

== Changelog ==

= 0.1.7 =
On phones the boroughs panel now scrolls away with the page instead of staying fixed over the charts. Tablets and computers are unchanged.

= 0.1.6 =
* Apprenticeship vacancies (England) corrected: every year was shown at double its true value, because the yearly total was added to the 12 months. 2025/26 is left out until the year is complete.
* Source lines and charts start at the same height across each row of panels, including where one source runs to two lines.

= 0.1.5 =
* Live adverts panel now states how many more adverts NHS Jobs and Civil Service Jobs list in Tees Valley. These are counted separately and are not in the bars.

= 0.1.4 =
* New panel: live apprenticeship adverts per 100,000 working-age residents for each borough, Tees Valley, the North East and England, with the counts in the rollover. Counts refresh weekly from the DfE Display Advert API through the shared data repo.

= 0.1.3 =
Starts by sex now lists female first and uses dark blue and turquoise in place of dark blue and dark pink. Ethnic group labels follow the GOV.UK style, from the shared data feed.

= 0.1.2 =
Levy vs non-levy starts and the provider-type panel now compare England with the North East as percentages, with the underlying counts in the rollover. The four smallest provider types are combined in the chart and listed in the rollover. North East series use the DESIGN.md rust (#B7410E) in place of grey.

= 0.1.1 =
Choropleth projection fix: apply the cosine-of-latitude correction so the Tees Valley map is drawn in correct proportions (it was stretched east-west).

= 0.1.0 =
Initial release. KPI tiles; starts by borough; starts over time; starts per 1,000 residents; level, age
and sex composition; ethnicity and sector-subject-area snapshots; a GSS-keyed per-head choropleth; and
England / North East context (achievement rate, levy split, provider type, vacancies). Read live from
rcvda/tees-valley-apprenticeships with a bundled fallback. Borough identity colours from rcvda-core
tokens; Analysis-Function palette for non-identity series. Tees Valley shown by default.
