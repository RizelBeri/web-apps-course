import { readFileSync } from 'node:fs';
import { createServer } from 'node:http';

const ROUTES = {
  '/': 'index.html',
  '/about': 'about.html',
  '/styles.css': 'styles.css',
};

function readPublicFile(filename) {
  const filePath = new URL(`./public/${filename}`, import.meta.url);
  return readFileSync(filePath, 'utf-8');
}

const server = createServer((req, res) => {
  const path = req.url.split('?')[0];
  const filename = ROUTES[path] ?? '404.html';
  let status = ROUTES[path] ? 200 : 404;
  let contentType = filename.endsWith('.css')
    ? 'text/css; charset=utf-8'
    : 'text/html; charset=utf-8';

  let content;
  try {
    content = readPublicFile(filename);
  } catch {
    status = 404;
    contentType = 'text/html; charset=utf-8';
    try {
      content = readPublicFile('404.html');
    } catch {
      content = 'Not Found';
    }
  }

  const body = Buffer.from(content, 'utf-8');

  res.writeHead(status, {
    'Content-Type': contentType,
    'Content-Length': body.length,
  });
  res.end(body);
});

server.listen(3001, () => console.log('Server running on port 3001'));