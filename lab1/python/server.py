from http.server import BaseHTTPRequestHandler, HTTPServer
from pathlib import Path

BASE_DIR = Path(__file__).resolve().parent
PUBLIC_DIR = BASE_DIR / 'public'

ROUTES = {
    '/': 'index.html',
    '/about': 'about.html',
    '/styles.css': 'styles.css'
}


class Handler(BaseHTTPRequestHandler):

    def do_GET(self):
        path = self.path.split('?')[0]
        filename = ROUTES.get(path, '404.html')
        status = 200 if path in ROUTES else 404
        try:
            file_path = PUBLIC_DIR / filename
            content = file_path.read_text(encoding='utf-8')
        except OSError:
            content = 'Not Found'
            
        if filename.endswith('.css'):
            content_type = 'text/css; charset=utf-8'
        else:
            content_type = 'text/html; charset=utf-8'

        body = content.encode('utf-8')
        self.send_response(status)
        self.send_header('Content-Type', content_type)
        self.send_header('Content-Length', str(len(body)))
        self.end_headers()
        self.wfile.write(body)





httpd = HTTPServer(('localhost', 3002), Handler)
httpd.serve_forever()
