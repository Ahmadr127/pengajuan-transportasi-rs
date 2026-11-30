import os, re, collections

statuses = ['diajukan', 'diproses', 'digunakan', 'selesai', 'tidak_disetujui']
counts = collections.Counter()
for base in ['app', 'resources/views', 'routes']:
    for d, _, fs in os.walk(base):
        for f in fs:
            p = os.path.join(d, f)
            if not p.endswith('.php'):
                continue
            s = open(p, encoding='utf-8', errors='ignore').read()
            for st in statuses:
                counts[st] += len(re.findall(r"['\"]" + st + r"['\"]", s))
print('status literal occurrences:', dict(counts))

validate = 0
for d, _, fs in os.walk('app'):
    for f in fs:
        if f.endswith('.php'):
            s = open(os.path.join(d, f), encoding='utf-8', errors='ignore').read()
            validate += len(re.findall(r'->validate\(', s))
print('inline ->validate() calls:', validate)

# duplicated validation fragments
frags = collections.Counter()
for d, _, fs in os.walk('app'):
    for f in fs:
        if not f.endswith('.php'):
            continue
        s = open(os.path.join(d, f), encoding='utf-8', errors='ignore').read()
        for m in re.findall(r"'([a-z_.]+)'\s*=>\s*'([^']{6,80})'", s):
            frags[m] += 1
print('most repeated validation rules:')
for k, v in frags.most_common(10):
    if v > 1:
        print(v, k)
