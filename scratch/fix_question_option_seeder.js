const fs = require('fs');
const path = './database/seeders/Academic/QuestionOptionSeeder.php';

const content = fs.readFileSync(path, 'utf8');

// Find all defined seedPart methods
const definedMethods = new Set();
const methodRegex = /private function (seedPart\d+)\(\)/g;
let match;
while ((match = methodRegex.exec(content)) !== null) {
    definedMethods.add(match[1]);
}

console.log(`Found ${definedMethods.size} defined methods.`);

// Clean up run() method
const runMethodStart = content.indexOf('public function run(): void');
const runMethodEnd = content.indexOf('}', runMethodStart);

const runMethodContent = content.substring(runMethodStart, runMethodEnd + 1);

let updatedRunMethod = runMethodContent;
const callRegex = /\$this->(seedPart\d+)\(\);/g;

let callMatch;
let removedCount = 0;
while ((callMatch = callRegex.exec(runMethodContent)) !== null) {
    const methodName = callMatch[1];
    if (!definedMethods.has(methodName)) {
        console.log(`Removing undefined method call: ${methodName}`);
        updatedRunMethod = updatedRunMethod.replace(new RegExp(`\\s*\\$this->${methodName}\\(\\);`, 'g'), '');
        removedCount++;
    }
}

if (removedCount > 0) {
    const newContent = content.substring(0, runMethodStart) + updatedRunMethod + content.substring(runMethodEnd + 1);
    fs.writeFileSync(path, newContent);
    console.log(`Removed ${removedCount} undefined method calls and saved.`);
} else {
    console.log('No undefined method calls found.');
}
