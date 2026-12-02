#!/usr/bin/env python3
"""Language consistency check (no PHP needed).

1. lang/*.json: every locale has exactly the key set of en_US.json, with the same :placeholders.
2. lang/<locale>/*.php: every locale has the same files and the same (nested) keys as en_US.
3. Every literal __('...') / trans('...') used in resources/views, app and routes exists in en_US.json.
Exit code 1 on any problem.
"""
import json
import os
import re
import sys

ROOT = os.path.join(os.path.dirname(os.path.abspath(__file__)), '..')
LANG = os.path.join(ROOT, 'lang')
LOCALES = ['en_US', 'en_GB', 'it', 'de', 'pt']
problems = []


def load(loc):
    with open(os.path.join(LANG, loc + '.json'), encoding='utf-8') as f:
        return json.load(f)


base = load('en_US')


def ph(s):
    return sorted(re.findall(r':[A-Za-z_]+', s))


for loc in LOCALES[1:]:
    d = load(loc)
    for k in base.keys() - d.keys():
        problems.append('%s.json missing key: %r' % (loc, k))
    for k in d.keys() - base.keys():
        problems.append('%s.json extra key: %r' % (loc, k))
    for k, v in d.items():
        if k in base and ph(v) != ph(k):
            problems.append('%s.json placeholder mismatch: %r -> %r' % (loc, k, v))
        if not v.strip():
            problems.append('%s.json empty translation: %r' % (loc, k))

ARRAY_LINE = re.compile(r"""\s*'((?:[^'\x5c]|\x5c.)*)' => (\[|')""")


def php_keys(path):
    out, stack = [], []
    for line in open(path, encoding='utf-8').read().split('\n'):
        m = ARRAY_LINE.match(line)
        if m:
            if m.group(2) == '[':
                stack.append(m.group(1))
            else:
                out.append('.'.join(stack + [m.group(1)]))
        elif re.match(r'\s*\],?$', line) and stack:
            stack.pop()
    return set(out)


ref = {f: php_keys(os.path.join(LANG, 'en_US', f)) for f in os.listdir(os.path.join(LANG, 'en_US'))}
for loc in LOCALES[1:]:
    files = set(os.listdir(os.path.join(LANG, loc)))
    for f in ref.keys() - files:
        problems.append('%s/%s missing file' % (loc, f))
    for f in files & ref.keys():
        k = php_keys(os.path.join(LANG, loc, f))
        for x in ref[f] - k:
            problems.append('%s/%s missing key %s' % (loc, f, x))
        for x in k - ref[f]:
            problems.append('%s/%s extra key %s' % (loc, f, x))

PAT = re.compile(r"""(?:__|trans)\(\s*('(?:[^'\x5c]|\x5c.)*'|"(?:[^"\x5c]|\x5c.)*")""")
BS = chr(92)


def unq(t):
    q, body, out, i = t[0], t[1:-1], [], 0
    while i < len(body):
        if body[i] == BS and i + 1 < len(body) and body[i + 1] in (q, BS, '$'):
            out.append(body[i + 1])
            i += 2
            continue
        out.append(body[i])
        i += 1
    return ''.join(out)


for sub in ('resources/views', 'app', 'routes'):
    for dp, _, fn in os.walk(os.path.join(ROOT, sub)):
        for f in fn:
            if f.endswith('.php'):
                p = os.path.join(dp, f)
                for m in PAT.finditer(open(p, encoding='utf-8').read()):
                    k = unq(m.group(1))
                    if re.match(r'^[a-z_]+(\.[a-z_]+)+$', k):
                        continue  # group keys such as passwords.reset
                    if k not in base:
                        problems.append('%s uses untranslated key %r' % (os.path.relpath(p, ROOT), k))

if problems:
    print('\n'.join(problems[:200]))
    print('%d problem(s)' % len(problems))
    sys.exit(1)
print('OK: %d JSON keys x %d locales, %d PHP group files per locale, all code keys present.' % (len(base), len(LOCALES), len(ref)))
