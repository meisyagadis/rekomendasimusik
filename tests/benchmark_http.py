import concurrent.futures
import json
import statistics
import time
import urllib.error
import urllib.request

BASE_URL = "https://web-production-ad3d06e0.up.railway.app"
THREADS = 10
LOOPS = 3

SCENARIOS = [
    ("GET /", "GET", "/", None),
    ("GET /login", "GET", "/login", None),
    ("GET /api/songs", "GET", "/api/songs", None),
    ("POST /api/search/lyric", "POST", "/api/search/lyric", {"query": "surat cinta", "top_k": 5}),
    ("POST /api/recommend", "POST", "/api/recommend", {"id_user": 2, "top_n": 10}),
]


def hit(method: str, path: str, payload):
    url = BASE_URL + path
    data = json.dumps(payload).encode("utf-8") if payload is not None else None
    headers = {"Content-Type": "application/json"} if payload is not None else {}
    req = urllib.request.Request(url, data=data, headers=headers, method=method)
    t0 = time.perf_counter()
    try:
        with urllib.request.urlopen(req, timeout=30) as resp:
            body = resp.read()
            ms = (time.perf_counter() - t0) * 1000
            return resp.status, ms, len(body), None
    except urllib.error.HTTPError as e:
        ms = (time.perf_counter() - t0) * 1000
        return e.code, ms, 0, str(e)
    except Exception as e:
        ms = (time.perf_counter() - t0) * 1000
        return 0, ms, 0, str(e)


def run_benchmark():
    print(f"Target: {BASE_URL} | Threads: {THREADS} | Loops/thread: {LOOPS}")
    print(f"{'Endpoint':<25}{'N':>5}{'OK':>5}{'Err':>5}{'Avg(ms)':>10}{'P95(ms)':>10}{'Max(ms)':>10}{'RPS':>8}")
    print("-" * 78)

    total_start = time.perf_counter()
    total_reqs = 0

    for label, method, path, payload in SCENARIOS:
        n_reqs = THREADS * LOOPS
        total_reqs += n_reqs
        t_scen = time.perf_counter()
        with concurrent.futures.ThreadPoolExecutor(max_workers=THREADS) as ex:
            futures = [ex.submit(hit, method, path, payload) for _ in range(n_reqs)]
            results = [f.result() for f in futures]
        elapsed = time.perf_counter() - t_scen

        ok = sum(1 for status, _, _, _ in results if 200 <= status < 300)
        err = n_reqs - ok
        times = sorted(ms for _, ms, _, _ in results)
        avg = statistics.mean(times)
        p95 = times[min(len(times) - 1, int(0.95 * len(times)))]
        mx = max(times)
        rps = n_reqs / elapsed if elapsed > 0 else 0
        print(f"{label:<25}{n_reqs:>5}{ok:>5}{err:>5}{avg:>10.1f}{p95:>10.1f}{mx:>10.1f}{rps:>8.2f}")

    total_elapsed = time.perf_counter() - total_start
    print("-" * 78)
    print(f"Total requests: {total_reqs} in {total_elapsed:.2f}s")


if __name__ == "__main__":
    run_benchmark()

