# AI_DECISIONS.md

## AI Decision Review

### 1. Product card layout
- Issue: initial AI-generated product cards were simple and lacked clear visual hierarchy.
- Decision: added card headings, category tags, and descriptive text to improve readability.
- Manual correction: refined the CSS so product cards match the landing page design.

### 2. Responsive navigation and layout
- Issue: the first version was not fully responsive at narrow widths.
- Decision: added media queries for header and grid layouts.
- Manual correction: adjusted spacing and stack order for mobile screens.

### 3. Search and filtering logic
- Issue: the raw filter implementation did not handle case-insensitive matching across tags.
- Decision: changed the filter function to search across name, description, and tags.
- Manual correction: verified the category dropdown updates dynamically from JSON.
