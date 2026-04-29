const fs = require('fs');
const path = require('path');

const seedersDirs = [
    './database/seeders/Academic',
    './database/seeders/Marketing'
];

function processFile(filePath) {
    const content = fs.readFileSync(filePath, 'utf8');

    // Find all defined seedPart methods
    const definedMethods = new Set();
    const methodRegex = /private function (seedPart\d+)\(\)/g;
    let match;
    while ((match = methodRegex.exec(content)) !== null) {
        definedMethods.add(match[1]);
    }

    // Clean up run() method
    const runMethodStart = content.indexOf('public function run(): void');
    if (runMethodStart === -1) return;
    
    const runMethodEnd = content.indexOf('}', runMethodStart);
    if (runMethodEnd === -1) return;

    const runMethodContent = content.substring(runMethodStart, runMethodEnd + 1);
    let updatedRunMethod = runMethodContent;
    const callRegex = /\$this->(seedPart\d+)\(\);/g;

    let callMatch;
    let removedCount = 0;
    while ((callMatch = callRegex.exec(runMethodContent)) !== null) {
        const methodName = callMatch[1];
        if (!definedMethods.has(methodName)) {
            updatedRunMethod = updatedRunMethod.replace(new RegExp(`\\s*\\$this->${methodName}\\(\\);`, 'g'), '');
            removedCount++;
        }
    }

    if (removedCount > 0) {
        const newContent = content.substring(0, runMethodStart) + updatedRunMethod + content.substring(runMethodEnd + 1);
        fs.writeFileSync(filePath, newContent);
        console.log(`[${path.basename(filePath)}] Removed ${removedCount} undefined method calls.`);
    }
}

seedersDirs.forEach(dir => {
    if (fs.existsSync(dir)) {
        const files = fs.readdirSync(dir);
        files.forEach(file => {
            if (file.endsWith('Seeder.php')) {
                processFile(path.join(dir, file));
            }
        });
    }
});
