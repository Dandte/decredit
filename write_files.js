const fs = require('fs');
const dir = 'c:\Users\AGUILA555\Pictures\Decredit\resources\views\branches\';
const data = JSON.parse(fs.readFileSync('c:\Users\AGUILA555\Pictures\Decredit\blade_data.json', 'utf8'));
for (const [name, content] of Object.entries(data)) {
  fs.writeFileSync(dir + name, content, 'utf8');
  console.log(name + ' written');
}