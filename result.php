<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Benchmark Results - orestislef.gr</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', 'Helvetica Neue', sans-serif;
            background: #fbfbfd;
            color: #1d1d1f;
            min-height: 100vh;
            line-height: 1.47059;
            font-size: 17px;
            -webkit-font-smoothing: antialiased;
        }

        @media (prefers-color-scheme: dark) {
            body {
                background: #000000;
                color: #f5f5f7;
            }
        }

        .container {
            min-height: 100vh;
            padding: 60px 20px;
            max-width: 1000px;
            margin: 0 auto;
            animation: fadeIn 0.8s cubic-bezier(0.28, 0.11, 0.32, 1);
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(40px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #0071e3;
            text-decoration: none;
            font-size: 17px;
            margin-bottom: 32px;
            transition: all 0.3s cubic-bezier(0.28, 0.11, 0.32, 1);
        }

        @media (prefers-color-scheme: dark) {
            .back-link {
                color: #2997ff;
            }
        }

        .back-link:hover {
            transform: translateX(-4px);
        }

        .header {
            text-align: center;
            margin-bottom: 48px;
        }

        .test-badge {
            display: inline-block;
            padding: 8px 16px;
            background: #0071e3;
            color: #fff;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        @media (prefers-color-scheme: dark) {
            .test-badge {
                background: #2997ff;
            }
        }

        .main-title {
            font-size: clamp(32px, 5vw, 48px);
            font-weight: 600;
            color: #1d1d1f;
            margin-bottom: 8px;
        }

        @media (prefers-color-scheme: dark) {
            .main-title {
                color: #f5f5f7;
            }
        }

        .subtitle {
            font-size: 17px;
            color: #6e6e73;
        }

        @media (prefers-color-scheme: dark) {
            .subtitle {
                color: #a1a1a6;
            }
        }

        .score-card {
            background: linear-gradient(135deg, #0071e3 0%, #2997ff 100%);
            border-radius: 18px;
            padding: 48px 32px;
            text-align: center;
            color: #fff;
            margin-bottom: 24px;
            box-shadow: 2px 4px 24px rgba(0, 113, 227, 0.3);
        }

        .score-value {
            font-size: 72px;
            font-weight: 700;
            margin-bottom: 8px;
            line-height: 1;
        }

        .score-label {
            font-size: 21px;
            opacity: 0.9;
            margin-bottom: 16px;
        }

        .score-rating {
            font-size: 28px;
            font-weight: 600;
        }

        .metrics-card {
            background: #fff;
            border-radius: 18px;
            padding: 32px;
            box-shadow: 2px 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 24px;
        }

        @media (prefers-color-scheme: dark) {
            .metrics-card {
                background: #1d1d1f;
                box-shadow: 2px 4px 12px rgba(0, 0, 0, 0.3);
            }
        }

        .metrics-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 24px;
            color: #1d1d1f;
        }

        @media (prefers-color-scheme: dark) {
            .metrics-title {
                color: #f5f5f7;
            }
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
        }

        .metric-item {
            background: #f5f5f7;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
        }

        @media (prefers-color-scheme: dark) {
            .metric-item {
                background: #000;
            }
        }

        .metric-value {
            font-size: 32px;
            font-weight: 700;
            color: #0071e3;
            margin-bottom: 4px;
        }

        @media (prefers-color-scheme: dark) {
            .metric-value {
                color: #2997ff;
            }
        }

        .metric-label {
            font-size: 14px;
            color: #6e6e73;
            font-weight: 500;
        }

        @media (prefers-color-scheme: dark) {
            .metric-label {
                color: #a1a1a6;
            }
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #e5e5e7;
        }

        @media (prefers-color-scheme: dark) {
            .info-row {
                border-bottom-color: #424245;
            }
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            font-weight: 600;
            color: #1d1d1f;
        }

        @media (prefers-color-scheme: dark) {
            .info-label {
                color: #f5f5f7;
            }
        }

        .info-value {
            color: #6e6e73;
        }

        @media (prefers-color-scheme: dark) {
            .info-value {
                color: #a1a1a6;
            }
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 14px 28px;
            background: #0071e3;
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 17px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.28, 0.11, 0.32, 1);
            font-family: inherit;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            background: #0077ed;
            transform: scale(1.05);
        }

        .btn-secondary {
            background: #f5f5f7;
            color: #1d1d1f;
        }

        .btn-secondary:hover {
            background: #e8e8ed;
        }

        @media (prefers-color-scheme: dark) {
            .btn-secondary {
                background: #424245;
                color: #f5f5f7;
            }

            .btn-secondary:hover {
                background: #515154;
            }
        }

        .error-message {
            text-align: center;
            padding: 48px 32px;
            background: #fff;
            border-radius: 18px;
            box-shadow: 2px 4px 12px rgba(0, 0, 0, 0.08);
        }

        @media (prefers-color-scheme: dark) {
            .error-message {
                background: #1d1d1f;
            }
        }

        .error-icon {
            font-size: 64px;
            margin-bottom: 16px;
        }

        .error-title {
            font-size: 24px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .error-text {
            color: #6e6e73;
        }

        @media (prefers-color-scheme: dark) {
            .error-text {
                color: #a1a1a6;
            }
        }

        @media (max-width: 768px) {
            .metrics-grid {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="/benchmark/" class="back-link">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="currentColor">
                <path d="M8 0L6.59 1.41 12.17 7H0v2h12.17l-5.58 5.59L8 16l8-8z" transform="rotate(180 8 8)"/>
            </svg>
            Run Your Own Benchmark
        </a>

        <div id="content">
            <!-- Content will be loaded dynamically -->
        </div>
    </div>

    <script>
        const urlParams = new URLSearchParams(window.location.search);
        const shareCode = urlParams.get('id');

        if (!shareCode) {
            showError('Invalid URL', 'No benchmark ID provided.');
        } else {
            loadResult(shareCode);
        }

        async function loadResult(shareCode) {
            try {
                const response = await fetch('api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'get_result',
                        share_code: shareCode
                    })
                });

                const data = await response.json();

                if (data.success && data.result) {
                    displayResult(data.result);
                } else {
                    showError('Result Not Found', 'This benchmark result does not exist or has been removed.');
                }
            } catch (error) {
                console.error('Error loading result:', error);
                showError('Error Loading Result', 'Failed to load benchmark data. Please try again.');
            }
        }

        function displayResult(result) {
            const testType = result.test_type.toUpperCase();
            const testIcon = result.test_type === 'cpu' ? '🧮' : '🎮';

            let rating = '';
            if (result.score < 200 || result.score < 5000) rating = '⭐ Basic';
            else if (result.score < 400 || result.score < 20000) rating = '⭐⭐ Good';
            else if (result.score < 700 || result.score < 50000) rating = '⭐⭐⭐ Great';
            else if (result.score < 1000 || result.score < 100000) rating = '⭐⭐⭐⭐ Excellent';
            else rating = '⭐⭐⭐⭐⭐ Outstanding';

            const date = new Date(result.created_at);
            const dateStr = date.toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });

            let metricsHtml = '';

            if (result.test_type === 'gpu') {
                metricsHtml = `
                    <div class="metric-item">
                        <div class="metric-value">${Math.round(result.gpu_avg_fps)}</div>
                        <div class="metric-label">Avg FPS</div>
                    </div>
                    <div class="metric-item">
                        <div class="metric-value">${Math.round(result.gpu_min_fps)}</div>
                        <div class="metric-label">Min FPS</div>
                    </div>
                    <div class="metric-item">
                        <div class="metric-value">${Math.round(result.gpu_max_fps)}</div>
                        <div class="metric-label">Max FPS</div>
                    </div>
                    <div class="metric-item">
                        <div class="metric-value">${parseInt(result.gpu_total_frames).toLocaleString()}</div>
                        <div class="metric-label">Total Frames</div>
                    </div>
                `;
            } else if (result.test_type === 'cpu') {
                metricsHtml = `
                    <div class="metric-item">
                        <div class="metric-value">${parseInt(result.cpu_digits_per_sec).toLocaleString()}</div>
                        <div class="metric-label">Digits/Second</div>
                    </div>
                    <div class="metric-item">
                        <div class="metric-value">${parseInt(result.cpu_digits_total).toLocaleString()}</div>
                        <div class="metric-label">Total Digits</div>
                    </div>
                    <div class="metric-item">
                        <div class="metric-value">${result.cpu_threads}</div>
                        <div class="metric-label">CPU Threads</div>
                    </div>
                    <div class="metric-item">
                        <div class="metric-value">30s</div>
                        <div class="metric-label">Duration</div>
                    </div>
                `;
            }

            document.getElementById('content').innerHTML = `
                <div class="header">
                    <div class="test-badge">${testIcon} ${testType} Test</div>
                    <h1 class="main-title">${parseInt(result.score).toLocaleString()}</h1>
                    <p class="subtitle">Performance Score</p>
                </div>

                <div class="score-card">
                    <div class="score-rating">${rating}</div>
                </div>

                <div class="metrics-card">
                    <h2 class="metrics-title">Performance Metrics</h2>
                    <div class="metrics-grid">
                        ${metricsHtml}
                    </div>
                </div>

                <div class="metrics-card">
                    <h2 class="metrics-title">Test Information</h2>
                    <div class="info-row">
                        <span class="info-label">Test Type</span>
                        <span class="info-value">${testType}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Date</span>
                        <span class="info-value">${dateStr}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Share Code</span>
                        <span class="info-value">${result.share_code}</span>
                    </div>
                </div>

                <div class="action-buttons">
                    <a href="/benchmark/" class="btn">Run Your Own Test</a>
                    <button class="btn btn-secondary" onclick="shareResult()">Share This Result</button>
                </div>
            `;
        }

        function showError(title, message) {
            document.getElementById('content').innerHTML = `
                <div class="error-message">
                    <div class="error-icon">⚠️</div>
                    <h2 class="error-title">${title}</h2>
                    <p class="error-text">${message}</p>
                    <br>
                    <a href="/benchmark/" class="btn">Go to Benchmark</a>
                </div>
            `;
        }

        function shareResult() {
            const url = window.location.href;
            if (navigator.share) {
                navigator.share({
                    title: 'My Benchmark Results',
                    text: 'Check out my benchmark results!',
                    url: url
                });
            } else {
                navigator.clipboard.writeText(url).then(() => {
                    alert('Link copied to clipboard!');
                });
            }
        }
    </script>
</body>
</html>
