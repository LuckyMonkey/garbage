FROM node:20-bookworm-slim AS build

WORKDIR /app

COPY package.json package-lock.json* tsconfig.json vite.config.ts index.html ./
COPY src/ ./src/

RUN npm install
RUN npm run build

FROM nginx:1.27-alpine

RUN apk add --no-cache nano \
  && mkdir -p /root/.nano \
  && printf 'include /usr/share/nano/*.nanorc\nset linenumbers\nset softwrap\nset nowrap\n' > /root/.nanorc

COPY --from=build /app/dist /usr/share/nginx/html
