import re
import os

def recover_file(log_filename, target_filename, output_filename):
    print(f"Recovering {target_filename}...")
    log_path = os.path.join(r'C:\Users\Ghozy\.gemini\antigravity\brain\46ff4461-087c-4636-90fe-2ac14cdbc19d\.system_generated\logs', 'overview.txt')
    
    with open(log_path, 'r', encoding='utf-8') as f:
        for line in f:
            if target_filename in line and ('multi_replace_file_content' in line or 'replace_file_content' in line):
                # Find TargetContent using regex
                # We look for TargetContent\": \" and end at \", \"ReplacementContent
                matches = re.findall(r'\"TargetContent\":\"(.*?)\",\"ReplacementContent\"', line)
                if matches:
                    content = matches[0]
                    # Manual unescape because unicode_escape is tricky
                    content = content.replace('\\n', '\n').replace('\\t', '\t').replace('\\r', '\r').replace('\\"', '"').replace('\\\\', '\\')
                    
                    with open(output_filename, 'w', encoding='utf-8') as out:
                        out.write(content)
                    print(f"Successfully restored {output_filename}")
                    return True
    print(f"Failed to recover {target_filename}")
    return False

recover_file('overview.txt', 'ProductCard.vue', 'ProductCard.vue')
recover_file('overview.txt', 'BestSeller.vue', 'BestSeller.vue')
recover_file('overview.txt', 'Header.vue', 'Header.vue')
recover_file('overview.txt', 'index.vue', 'index_restored.vue')
