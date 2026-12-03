#!/usr/bin/env python3
"""Carries translations from one theme's .po file into another theme's .pot.

Themes created from the same structure share most source strings, so a new theme starts
with the translation of an existing one. Strings that exist only in the new theme stay
untranslated and are listed.

Usage: scripts/i18n-carry.py FROM.po TO.pot OUT.po
"""
import datetime
import re
import sys

PLURALS = (
    '"Plural-Forms: nplurals=3; plural=(n%10==1 && n%100!=11 ? 0 : '
    'n%10>=2 && n%10<=4 && (n%100<10 || n%100>=20) ? 1 : 2);\\n"'
)


def read_blocks(path):
    with open(path, encoding='utf-8') as handle:
        return handle.read().strip('\n').split('\n\n')


def unquote(lines):
    text = ''
    for line in lines:
        match = re.match(r'^\s*(?:msg\w+(?:\[\d\])?\s+)?"(.*)"\s*$', line)
        if match:
            text += match.group(1)
    return text


def parse(block):
    """Returns ((context, msgid), msgstr lines) of one entry."""
    parts = {'msgctxt': [], 'msgid': [], 'msgstr': []}
    current = None
    for line in block.split('\n'):
        for name in ('msgctxt', 'msgid_plural', 'msgid', 'msgstr'):
            if line.startswith(name):
                current = 'msgid' if name == 'msgid_plural' else name
                break
        else:
            if not line.startswith('"'):
                current = None
        if current:
            parts[current].append(line)
    return (unquote(parts['msgctxt']), unquote(parts['msgid'])), parts['msgstr']


def main(source, template, target):
    known = {}
    for block in read_blocks(source)[1:]:
        key, msgstr = parse(block)
        if key[1] and unquote(msgstr):
            known[key] = msgstr

    blocks = read_blocks(template)
    header = blocks[0]
    header = header.replace('FULL NAME <EMAIL@ADDRESS>', 'Store Themes')
    header = header.replace('LANGUAGE <LL@li.org>', 'Ukrainian')
    header = re.sub(r'"Language: [^\n]*\n"', '', header)
    header = re.sub(r'"Plural-Forms:[^\n]*\n"', '', header)
    header = header.replace('YEAR-MO-DA HO:MI+ZONE', datetime.date.today().isoformat() + ' 12:00+0200')
    header = header.replace('"X-Domain', '"Language: uk\\n"\n' + PLURALS + '\n"X-Domain', 1)
    out, missing = [header], []
    for block in blocks[1:]:
        key, _ = parse(block)
        if key in known:
            lines = block.split('\n')
            first = next(i for i, line in enumerate(lines) if line.startswith('msgstr'))
            out.append('\n'.join(lines[:first] + known[key]))
        else:
            out.append(block)
            missing.append(key[1])
    with open(target, 'w', encoding='utf-8') as handle:
        handle.write('\n\n'.join(out) + '\n')
    print(f'{len(blocks) - 1 - len(missing)} translated, {len(missing)} left as they are:')
    for text in missing:
        print('  -', text[:70])


if __name__ == '__main__':
    if len(sys.argv) != 4:
        sys.exit(__doc__)
    main(*sys.argv[1:])
