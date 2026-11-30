import os, re, collections

root = 'resources/views'
files = []
for d, _, fs in os.walk(root):
    for f in fs:
        files.append(os.path.join(d, f))

style_attr = 0
style_blocks = 0
block_bytes = 0
important = 0
per = []
color_literals = collections.Counter()

for p in files:
    s = open(p, encoding='utf-8').read()
    a = len(re.findall(r'style="', s))
    b = len(re.findall(r'<style', s))
    style_attr += a
    style_blocks += b
    if b:
        for m in re.finditer(r'<style[^>]*>(.*?)</style>', s, re.S):
            block_bytes += len(m.group(1))
    important += s.count('!important')
    for m in re.findall(r'#[0-9a-fA-F]{3,6}\b', s):
        color_literals[m.lower()] += 1
    if a or b:
        per.append((a, b, p))

print('inline style attributes:', style_attr)
print('inline <style> blocks:', style_blocks, 'bytes:', block_bytes)
print('!important inside views:', important)
print('distinct hex colors in views:', len(color_literals))
print('top hex colors:', color_literals.most_common(8))
print('--- heaviest files (style attrs, style blocks) ---')
for a, b, p in sorted(per, reverse=True)[:15]:
    print(a, b, p)
