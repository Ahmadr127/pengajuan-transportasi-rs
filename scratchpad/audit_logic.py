import os, re

files = []
for d, _, fs in os.walk('resources/views'):
    for f in fs:
        files.append(os.path.join(d, f))

query_hits = []
php_blocks = 0
script_tags = 0
script_bytes = 0
alpine_expr = 0

for p in files:
    s = open(p, encoding='utf-8').read()
    php_blocks += len(re.findall(r'@php', s))
    script_tags += len(re.findall(r'<script', s))
    for m in re.finditer(r'<script[^>]*>(.*?)</script>', s, re.S):
        script_bytes += len(m.group(1))
    alpine_expr += len(re.findall(r'(?:x-data|x-init|x-show|x-if|x-for|x-model|@click|@change|@submit|:class)\b', s))
    hits = re.findall(r'(?:->where\(|::where\(|DB::|\$[a-zA-Z_]+->load\(|\$[a-zA-Z_]+->count\(|::all\(\)|::query\()', s)
    if hits:
        query_hits.append((len(hits), p, hits[:4]))

print('@php blocks:', php_blocks)
print('<script> tags:', script_tags, 'bytes:', script_bytes)
print('alpine/x-bind directives:', alpine_expr)
print('--- views with DB/model access ---')
for n, p, h in sorted(query_hits, reverse=True):
    print(n, p, h)
