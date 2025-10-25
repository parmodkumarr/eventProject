const { createProxyMiddleware } = require("http-proxy-middleware");

module.exports = function (app) {
  app.use(
    "/api",
    createProxyMiddleware({
      target: "http://localhost:8000", // change if your backend uses a different port
      changeOrigin: true,
      secure: false, // set true if backend has valid TLS cert; false if self-signed
      logLevel: "debug",
      onError(err, req, res) {
        console.error("Proxy error:", err.message);
        if (!res.headersSent) {
          res.writeHead(502, { "Content-Type": "application/json" });
        }
        res.end(JSON.stringify({ error: "Proxy error", details: err.message }));
      },
    })
  );
};