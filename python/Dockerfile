FROM python:3.12-slim

WORKDIR /app

COPY app.py .

RUN python -m pip install --no-cache-dir --upgrade pip && \
    python -m pip install --no-cache-dir Flask

EXPOSE 5000

CMD ["python", "app.py"]
