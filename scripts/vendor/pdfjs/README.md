# pdf.js (vendored)

`pdfjs-dist` **6.5.438** from npm, legacy build, Apache-2.0. Used by `js/pages/issue.js`.

- `pdf.min.js`, `pdf.worker.min.js`: unmodified `legacy/build/*.min.mjs`, renamed to `.js` because some
  web servers send `.mjs` with a MIME type that browsers refuse to run.
- `wasm/`: decoders for JPEG 2000, JBIG2 (common in scans) and ICC colour, fetched only by PDFs that need them.
- Not included: `cmaps`, `standard_fonts`. They only matter for PDFs whose fonts are not embedded.

To update: `npm pack pdfjs-dist@<version>`, copy the same files, and change the version here. The two `.js` files must match.
