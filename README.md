# rcvda-apprenticeships

WordPress plugin rendering RCVDA's current-system Tees Valley apprenticeships dashboard (2020/21
onward) via the `[rcvda_apprenticeships]` shortcode: KPI tiles and hand-built inline-SVG panels for
starts, achievements and participation by level, age and sex; per-head rates; an ethnicity and
sector-subject-area snapshot; a GSS-keyed choropleth; and England / North East context. No external
JavaScript libraries.

Data is read live from [`rcvda/tees-valley-apprenticeships`](https://github.com/rcvda/tees-valley-apprenticeships)
over jsDelivr, with a bundled copy inside the plugin as fallback. Its sibling
[`rcvda-apprenticeships-history`](https://github.com/rcvda/rcvda-apprenticeships-history) renders the
long-view retrospective from the same dataset.

## Layout

- `plugin/rcvda-apprenticeships/`: the plugin (PHP shortcode, `assets/css/ap.css`, `assets/js/ap.js`,
  bundled `assets/data/`).
- `build/build.sh`: refresh the bundled payload from the data repo, then package the zip.
- `dist/`: build output (CI rebuilds on release).

## Release

Releases are built by GitHub Actions on a `vX.Y.Z` tag. A version bump is not shipped until its tag
exists; push tags one at a time.
