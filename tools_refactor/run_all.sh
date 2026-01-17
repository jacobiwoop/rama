#!/usr/bin/env bash
# Run the full refactor pipeline on base.html, then build main.html structured.
set -euo pipefail

HTML=${1:-base.html}

# 1) Extract base64 assets
python3 tools_refactor/extract_base64_assets.py "$HTML"

# 2) Move inline styles to a file
python3 tools_refactor/move_inline_styles.py "$HTML" assets/styles.css

# 3) Update CSP to allow external styles
python3 tools_refactor/update_csp.py "$HTML"

# 4) Split CSS
python3 tools_refactor/split_css.py assets/styles.css assets/css/

# 5) Repoint the HTML to the 3 css files (simple replace)
sed -i "s#href=\"assets/styles.css\"#href=\"assets/css/base.css\"\/><link rel=\"stylesheet\" href=\"assets/css/layout.css\"\/><link rel=\"stylesheet\" href=\"assets/css/components.css\"#g" "$HTML"

# 6) Copy to main.html (optional step before format)
cp -f "$HTML" main.html

# 7) Format main.html
python3 tools_refactor/format_html_with_comments.py main.html

echo "Pipeline completed for $HTML"
