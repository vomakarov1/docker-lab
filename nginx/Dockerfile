FROM nginx:1.29-alpine

ARG CONTAINER_UID
ARG CONTAINER_GID

ARG CONTAINER_USER
ARG CONTAINER_GROUP

RUN addgroup -g ${CONTAINER_GID} ${CONTAINER_GROUP} || true
RUN adduser -D -u ${CONTAINER_UID} -G ${CONTAINER_GROUP} ${CONTAINER_USER} || true

RUN rm /etc/nginx/conf.d/default.conf
COPY default.conf /etc/nginx/conf.d/default.conf

RUN sed -i "s/user nginx;/user ${CONTAINER_USER};/" /etc/nginx/nginx.conf
RUN sed -i 's|/run/nginx.pid|/tmp/nginx.pid|' /etc/nginx/nginx.conf
RUN chown -R ${CONTAINER_USER}:${CONTAINER_GROUP} /var/log/nginx /var/cache/nginx

USER ${CONTAINER_USER}

CMD ["nginx", "-g", "daemon off;"]
