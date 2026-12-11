"""
Activate Custom Domain Configuration
Run this script once muhammadsalmanportfolio.com DNS is configured:
    python scripts/set_domain.py https://muhammadsalmanportfolio.com
"""

import os
import re
import sqlite3
import sys

BASE_DIR = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))


def update_domain(raw_domain: str):
    domain = raw_domain.strip().rstrip('/')
    if not domain.startswith('http://') and not domain.startswith('https://'):
        domain = 'https://' + domain

    host = re.sub(r'^https?://', '', domain).split('/')[0]

    # 1. Update SQLite site_settings & cv_sections
    db_path = os.path.join(BASE_DIR, 'database', 'portfolio.sqlite')
    if os.path.exists(db_path):
        conn = sqlite3.connect(db_path)
        cur = conn.cursor()
        exists = cur.execute("SELECT id FROM site_settings WHERE setting_key = 'site_url'").fetchone()
        if exists:
            cur.execute("UPDATE site_settings SET setting_value = ? WHERE setting_key = 'site_url'", (domain,))
        else:
            cur.execute(
                "INSERT INTO site_settings (setting_key, setting_value, setting_group, description) VALUES (?, ?, ?, ?)",
                ('site_url', domain, 'seo', 'Canonical public portfolio URL')
            )
        conn.commit()
        conn.close()

    # 2. Update sitemap.xml
    sitemap_path = os.path.join(BASE_DIR, 'sitemap.xml')
    sitemap_content = f"""<?xml version="1.0" encoding="UTF-8"?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
  <url>
    <loc>{domain}/</loc>
    <lastmod>2026-12-11</lastmod>
    <changefreq>weekly</changefreq>
    <priority>1.0</priority>
  </url>
  <url>
    <loc>{domain}/cv.html</loc>
    <lastmod>2026-12-11</lastmod>
    <changefreq>monthly</changefreq>
    <priority>0.9</priority>
  </url>
</urlset>
"""
    with open(sitemap_path, 'w', encoding='utf-8') as f:
        f.write(sitemap_content)

    # 3. Update robots.txt
    robots_path = os.path.join(BASE_DIR, 'robots.txt')
    robots_content = f"""User-agent: *
Disallow: /admin/
Disallow: /includes/
Disallow: /database/
Disallow: /scripts/
Disallow: /api/
Allow: /
Allow: /cv.html
Allow: /cv.php
Allow: /assets/

Sitemap: {domain}/sitemap.xml
"""
    with open(robots_path, 'w', encoding='utf-8') as f:
        f.write(robots_content)

    # 4. Write CNAME for GitHub Pages custom domain if requested with --write-cname
    if '--write-cname' in sys.argv:
        cname_path = os.path.join(BASE_DIR, 'CNAME')
        with open(cname_path, 'w', encoding='utf-8') as f:
            f.write(host + '\n')
        print(f"Created CNAME -> {host}")

    print(f"Updated canonical SEO URLs, sitemap.xml, and robots.txt to: {domain}")
    print("Next step: Rebuild static HTML (python scripts/build_static.py) and push to GitHub.")


if __name__ == '__main__':
    target = sys.argv[1] if len(sys.argv) > 1 and not sys.argv[1].startswith('--') else 'https://muhammadsalmanportfolio.com'
    update_domain(target)
