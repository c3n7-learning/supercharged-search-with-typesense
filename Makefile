get-books-schema:
	curl http://localhost:8108/collections/books -H "X-TYPESENSE-API-KEY: xyz" | jq
