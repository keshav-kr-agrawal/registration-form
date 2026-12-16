# Minimal PHP image for hosts that run Docker (Render, Fly, Railway, Koyeb...).
FROM php:8.3-cli

WORKDIR /app
COPY . /app

ENV PORT=8080
EXPOSE 8080

# The built-in server is fine for a form like this. Put Apache or nginx in
# front of it (or use a shared host) if it ever needs real traffic.
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT} -t /app"]
