#!/usr/bin/env python3
"""Static file server for the generated preview, with caching disabled.

`python3 -m http.server` sends no Cache-Control header, so browsers are free to
reuse a page heuristically. That means a page fetched before an edit can keep
being served from cache, and new sections never appear. This server always
sends no-store, so a normal reload always shows the current build.

Usage:
    python3 tools/preview_server.py [directory] [port]
"""

import functools
import http.server
import os
import sys


class Handler(http.server.SimpleHTTPRequestHandler):
    def end_headers(self):
        self.send_header("Cache-Control", "no-store, no-cache, must-revalidate, max-age=0")
        self.send_header("Pragma", "no-cache")
        self.send_header("Expires", "0")
        super().end_headers()

    def log_message(self, fmt, *args):  # keep the log quiet
        pass


def main():
    directory = sys.argv[1] if len(sys.argv) > 1 else os.path.join(
        os.path.dirname(os.path.abspath(__file__)), "..", ".preview"
    )
    port = int(sys.argv[2]) if len(sys.argv) > 2 else 8000
    handler = functools.partial(Handler, directory=directory)
    server = http.server.ThreadingHTTPServer(("0.0.0.0", port), handler)
    print(f"serving {os.path.abspath(directory)} on http://0.0.0.0:{port}/ (no-store)")
    server.serve_forever()


if __name__ == "__main__":
    main()
