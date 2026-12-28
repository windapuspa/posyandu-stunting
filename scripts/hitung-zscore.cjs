const { createAnthro } = require('@flame-cai/anthro');
const fs = require('fs');

const names = ['wfa', 'lhfa', 'bmi', 'acfa', 'wfl', 'wfh'];

const load = (mode, name) => {
    const path = require.resolve(`@flame-cai/anthro/data/${mode}_${name}.json`);
    return JSON.parse(fs.readFileSync(path, 'utf8'));
};

const anthro = createAnthro(
    Object.fromEntries(names.map(n => [n, load('day', n)])),
    Object.fromEntries(names.map(n => [n, load('month', n)]))
);

let input = '';

process.stdin.on('data', data => input += data);

process.stdin.on('end', () => {
    try {
        const params = JSON.parse(input);
        const result = anthro.compute(params);

        console.log(JSON.stringify({
            z_lhfa: result.z_lhfa,
            lhfa: result.lhfa,
            age_days: result.age_days,
            flag_lhfa: result.flag_lhfa,
            errors: result.errors,
            warnings: result.warnings
        }));
    } catch (error) {
        console.error(error.message);
        process.exitCode = 1;
    }
});
