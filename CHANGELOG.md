# Changelog — RCVDA Apprenticeships

## 2027-01-02 — v0.1.7 — Boroughs panel no longer covers the charts on phones
On phones the boroughs panel now scrolls away with the page instead of staying fixed over the charts. Tablets and computers are unchanged. Same fix as rcvda-suspensions-exclusions v0.3.6.

## 0.1.6
Apprenticeship vacancies (England) corrected: every year was shown at double its true value, because the yearly total was added to the 12 months. 2025/26 is left out until the year is complete.

Source lines and charts start at the same height across each row of panels, including where one source runs to two lines.

## 0.1.5
Live adverts panel now states how many more adverts NHS Jobs and Civil Service Jobs list in Tees Valley. These are counted separately and are not in the bars.

## 0.1.4
New panel: live apprenticeship adverts per 100,000 working-age residents for each borough, Tees Valley, the North East and England, with the counts in the rollover. Counts refresh weekly from the DfE Display Advert API through the shared data repo.

## 0.1.3
Starts by sex now lists female first and uses dark blue and turquoise in place of dark blue and dark pink. Ethnic group labels follow the GOV.UK style, from the shared data feed.

## 0.1.2
Levy vs non-levy starts and the provider-type panel now compare England with the North East as percentages, with the underlying counts in the rollover. The four smallest provider types are combined in the chart and listed in the rollover. North East series use the DESIGN.md rust (#B7410E) in place of grey.

## 0.1.1
Choropleth projection fix: apply the cosine-of-latitude correction so the Tees Valley map is drawn in correct proportions (it was stretched east-west).

## 0.1.0
Initial release — the current-system Tees Valley apprenticeships dashboard (2020/21 onward).

- `[rcvda_apprenticeships]` shortcode: KPI tiles; starts by borough; starts over time (boroughs +
  Tees Valley); starts per 1,000 residents (with North East and England); level, age and sex
  composition; a 2024/25 ethnicity and sector-subject-area snapshot; a GSS-keyed per-head choropleth;
  and England / North East context (achievement rate over time, levy split, provider type, vacancies).
- Hand-built inline SVG, no external libraries. Reuses the estate dashboard house pattern: year
  selector, borough spotlight, theme-aware tooltips, and every count carrying its underlying numbers.
- Reads `rcvda/tees-valley-apprenticeships` live over jsDelivr with a bundled fallback.
