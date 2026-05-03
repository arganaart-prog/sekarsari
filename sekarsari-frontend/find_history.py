import os
import json
import datetime

history_dir = r'C:\Users\Ghozy\AppData\Roaming\Code\User\History'
for d in os.listdir(history_dir):
    p = os.path.join(history_dir, d, 'entries.json')
    if os.path.exists(p):
        with open(p, 'r', encoding='utf-8') as f:
            try:
                data = json.load(f)
                res = data.get('resource', '')
                if 'pages/index.vue' in res or 'kota/index.vue' in res:
                    print('Found:', res, 'in', p)
                    for e in data.get('entries', []):
                        ts = e['timestamp']
                        dt = datetime.datetime.fromtimestamp(ts/1000)
                        print('  - ' + str(e['id']) + ': ' + str(dt) + ' (' + str(ts) + ')')
            except Exception as e:
                pass
