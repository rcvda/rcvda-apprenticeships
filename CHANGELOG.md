# Changelog — RCVDA Apprenticeships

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
