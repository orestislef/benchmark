// Web Worker for Pi calculation using multiple algorithms
// This runs in a separate thread to maximize CPU usage

class PiCalculator {
    constructor() {
        this.digits = [];
        this.position = 0;
    }

    // Machin's formula for Pi calculation
    // Pi/4 = 4*arctan(1/5) - arctan(1/239)
    calculatePiMachin(numDigits) {
        const digits = [];

        // Using string-based arbitrary precision arithmetic
        let pi = this.computeArctan(1, 5, numDigits);
        pi = this.multiplyByScalar(pi, 4);
        const term2 = this.computeArctan(1, 239, numDigits);
        pi = this.subtract(pi, term2);
        pi = this.multiplyByScalar(pi, 4);

        return pi;
    }

    // Compute arctan(x/y) using Taylor series
    computeArctan(x, y, numTerms) {
        const result = new Array(numTerms + 10).fill(0);
        const xPower = new Array(numTerms + 10).fill(0);
        xPower[0] = (x * 10000) / y; // Scale for precision

        let currentPower = xPower[0];
        let divisor = 1;
        let sign = 1;

        for (let i = 0; i < numTerms; i++) {
            const term = Math.floor((currentPower * sign) / divisor);
            result[0] += term;

            // Compute next power: x^(2n+1) / y^(2n+1)
            currentPower = Math.floor((currentPower * x * x) / (y * y));
            divisor += 2;
            sign = -sign;

            if (Math.abs(term) < 1) break;
        }

        return result;
    }

    multiplyByScalar(arr, scalar) {
        return arr.map(x => x * scalar);
    }

    subtract(arr1, arr2) {
        const result = [];
        for (let i = 0; i < Math.max(arr1.length, arr2.length); i++) {
            result[i] = (arr1[i] || 0) - (arr2[i] || 0);
        }
        return result;
    }

    // Spigot algorithm for streaming Pi digits
    // This is more efficient for producing digits one at a time
    *spigotAlgorithm(numDigits) {
        const len = Math.floor(10 * numDigits / 3) + 1;
        const a = new Array(len).fill(2);
        let nines = 0;
        let predigit = 0;

        for (let j = 0; j < numDigits; j++) {
            let q = 0;

            for (let i = len - 1; i >= 0; i--) {
                const x = 10 * a[i] + q * (i + 1);
                a[i] = x % (2 * i + 1);
                q = Math.floor(x / (2 * i + 1));
            }

            a[0] = q % 10;
            q = Math.floor(q / 10);

            if (q === 9) {
                nines++;
            } else if (q === 10) {
                yield String(predigit + 1);
                for (let k = 0; k < nines; k++) yield '0';
                predigit = 0;
                nines = 0;
            } else {
                if (j > 0) yield String(predigit);
                predigit = q;
                if (nines !== 0) {
                    for (let k = 0; k < nines; k++) yield '9';
                    nines = 0;
                }
            }
        }
        yield String(predigit);
    }

    // Bailey–Borwein–Plouffe formula - good for parallel computation
    // Can compute arbitrary hexadecimal digits without computing previous digits
    calculateBBP(d) {
        let s = 0;

        for (let k = 0; k <= d; k++) {
            const ak = 8 * k + 1;
            const bk = 8 * k + 4;
            const ck = 8 * k + 5;
            const dk = 8 * k + 6;

            s += (4 / ak - 2 / bk - 1 / ck - 1 / dk) / Math.pow(16, k);
        }

        return s;
    }

    // Chudnovsky algorithm - fastest convergence
    // Used by y-cruncher for world record computations
    calculateChudnovsky(iterations) {
        let sum = 0;
        let k = 0;

        while (k < iterations) {
            const numerator = this.factorial(6 * k) * (545140134 * k + 13591409);
            const denominator = this.factorial(3 * k) * Math.pow(this.factorial(k), 3) * Math.pow(-262537412640768000, k);

            sum += numerator / denominator;
            k++;

            if (Math.abs(numerator / denominator) < 1e-15) break;
        }

        return 1 / (12 * sum);
    }

    factorial(n) {
        if (n <= 1) return 1;
        let result = 1;
        for (let i = 2; i <= n; i++) {
            result *= i;
        }
        return result;
    }

    // High-precision Pi using series expansion
    // More intensive computation for CPU stress
    highPrecisionPi(terms) {
        let pi = 0;

        // Leibniz formula (slow convergence = more CPU work)
        for (let i = 0; i < terms; i++) {
            pi += Math.pow(-1, i) / (2 * i + 1);
        }
        pi *= 4;

        // Nilakantha series (faster convergence)
        let nilakantha = 3;
        for (let i = 1; i < terms / 10; i++) {
            const sign = i % 2 === 1 ? 1 : -1;
            nilakantha += sign * 4 / ((2 * i) * (2 * i + 1) * (2 * i + 2));
        }

        return (pi + nilakantha) / 2;
    }
}

// Worker message handler
let calculator = new PiCalculator();
let running = false;
let digitGenerator = null;

self.onmessage = function(e) {
    const { command, numDigits } = e.data;

    if (command === 'start') {
        running = true;
        digitGenerator = calculator.spigotAlgorithm(numDigits || 100000);

        // Start generating digits
        generateDigits();
    } else if (command === 'stop') {
        running = false;
    } else if (command === 'stress') {
        // Additional CPU stress with various algorithms
        stressCPU();
    }
};

function generateDigits() {
    if (!running) return;

    let batch = '';
    let count = 0;
    const batchSize = 100; // Send digits in batches

    try {
        for (let i = 0; i < batchSize; i++) {
            const result = digitGenerator.next();
            if (result.done) {
                running = false;
                self.postMessage({ type: 'complete', digits: batch });
                return;
            }
            batch += result.value;
            count++;
        }

        self.postMessage({ type: 'digits', digits: batch, count: count });

        // Continue generating (yields to event loop)
        if (running) {
            setTimeout(generateDigits, 0);
        }
    } catch (error) {
        self.postMessage({ type: 'error', message: error.message });
        running = false;
    }
}

function stressCPU() {
    // Additional intensive calculations to stress CPU
    const calc = new PiCalculator();

    // Perform multiple algorithm calculations simultaneously
    const iterations = 10000;

    for (let i = 0; i < 100; i++) {
        calc.highPrecisionPi(iterations);
        calc.calculateBBP(500);
        calc.calculateChudnovsky(100);

        // Matrix multiplications for extra CPU work
        const size = 100;
        const matrixA = Array(size).fill().map(() => Array(size).fill(Math.random()));
        const matrixB = Array(size).fill().map(() => Array(size).fill(Math.random()));
        multiplyMatrices(matrixA, matrixB);
    }

    if (running) {
        setTimeout(stressCPU, 10);
    }
}

function multiplyMatrices(a, b) {
    const result = [];
    for (let i = 0; i < a.length; i++) {
        result[i] = [];
        for (let j = 0; j < b[0].length; j++) {
            let sum = 0;
            for (let k = 0; k < a[0].length; k++) {
                sum += a[i][k] * b[k][j];
            }
            result[i][j] = sum;
        }
    }
    return result;
}
