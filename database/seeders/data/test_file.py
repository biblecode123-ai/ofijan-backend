try:
    with open(r'C:\Users\PC\Documents\ofijan-backend\database\seeders\data\raw_werabe_data.txt', 'r', encoding='utf-8') as f:
        data = f.read()
    with open(r'C:\Users\PC\Documents\ofijan-backend\database\seeders\data\test.txt', 'w') as f:
        f.write('success')
except Exception as e:
    with open(r'C:\Users\PC\Documents\ofijan-backend\database\seeders\data\test.txt', 'w') as f:
        f.write(str(e))
