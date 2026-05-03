import os
import json
from datetime import datetime

history_dir = r'C:\Users\Ghozy\AppData\Roaming\Code\User\History'
target_file = 'index.vue'

results = []

if os.path.exists(history_dir):
    for folder in os.listdir(history_dir):
        folder_path = os.path.join(history_dir, folder)
        entries_file = os.path.join(folder_path, 'entries.json')
        
        if os.path.exists(entries_file):
            try:
                with open(entries_file, 'r', encoding='utf-8') as f:
                    data = json.load(f)
                    
                if target_file.lower() in data.get('resource', '').replace('\\', '/').lower():
                    for entry in data.get('entries', []):
                        timestamp = entry.get('timestamp')
                        entry_id = entry.get('id')
                        
                        entry_file_path = os.path.join(folder_path, entry_id)
                        if os.path.exists(entry_file_path):
                            size = os.path.getsize(entry_file_path)
                            dt = datetime.fromtimestamp(timestamp/1000.0)
                            results.append({
                                'date': dt.strftime('%Y-%m-%d %H:%M:%S'),
                                'size': size,
                                'path': entry_file_path
                            })
            except Exception as e:
                pass

results.sort(key=lambda x: x['date'], reverse=True)
print(f'Found {len(results)} versions of index.vue')
for r in results:
    print(f"{r['date']} - Size: {r['size']} bytes - Path: {r['path']}")
