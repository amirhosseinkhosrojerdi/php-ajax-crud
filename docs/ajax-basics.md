# AJAX basics: from `$.ajax` to `fetch()`

AJAX means the page talks to the server **without reloading**. JavaScript sends
an HTTP request in the background, the server answers (today almost always with
JSON) and JavaScript updates part of the page.

## The 2021 version: jQuery

When I wrote the first version of this project, every call looked like this:

```js
$.ajax({
    url: 'delete.php',          // file, web service or website to call
    method: 'POST',             // GET to read, POST to change something
    data: { user_id: userId },  // what we send
    success: function (values) {
        alert(values);          // what the server answered
    }
});
```

## The same call today: `fetch()`

`fetch()` is built into every browser, so jQuery is no longer needed for this:

```js
const response = await fetch('api/users/delete.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrfToken },
    body: JSON.stringify({ id: userId }),
});
const data = await response.json();

if (!response.ok) {
    // 4xx / 5xx: fetch() does NOT throw for these, you have to check yourself
    throw new Error(data.message);
}
```

Differences worth knowing:

| | `$.ajax` | `fetch()` |
|---|---|---|
| needs a library | yes, jQuery | no |
| result | callbacks (`success`, `error`) | a Promise, works with `async`/`await` |
| HTTP errors (404, 422) | go to `error` | still "succeed"; check `response.ok` |
| sending a form with a file | `processData: false, contentType: false` | just pass `new FormData(form)` as `body` |
| JSON body | `JSON.stringify` + `contentType` | `JSON.stringify` + `Content-Type` header |

## On the PHP side

What the server reads depends on how the browser sent the data:

| Sent as | Content-Type | PHP reads it from |
|---|---|---|
| `FormData` (form, files) | `multipart/form-data` | `$_POST`, `$_FILES` |
| `URLSearchParams` / classic form | `application/x-www-form-urlencoded` | `$_POST` |
| `JSON.stringify(...)` | `application/json` | `json_decode(file_get_contents('php://input'), true)` |

And it should answer with JSON and a status code that means something:

```php
http_response_code(422);
header('Content-Type: application/json');
echo json_encode(['message' => 'Please correct the highlighted fields.', 'errors' => $errors]);
```

`200` OK, `201` created, `403` not allowed, `404` not found, `405` wrong
method, `422` validation failed, `500` server error. The JavaScript then shows
the message, or the error next to each field, without guessing.

## DataTables in server-side mode

With 12 rows you can send the whole table to the browser. With 100 000 you
can't. In server-side mode DataTables sends the state of the table on every
change, and PHP returns only the rows for that page:

```
browser → { draw: 3, start: 20, length: 10,
            search: { value: "kar" },
            order: [{ column: 4, dir: "desc" }] }

PHP     → SELECT ... WHERE firstname LIKE ... ORDER BY age DESC LIMIT 20, 10

browser ← { draw: 3, recordsTotal: 12000, recordsFiltered: 41, data: [ ...10 rows ] }
```

- `draw` is echoed back so DataTables can ignore an old response that arrives late.
- `order[0].column` is a number. PHP maps it to a column name with a whitelist;
  putting the value from the request into `ORDER BY` would be SQL injection,
  because placeholders can't be used for column names.

## Security checklist for AJAX endpoints

- **Prepared statements** for every value in SQL.
- **Escape on output**: in PHP with `htmlspecialchars`, in DataTables with `DataTable.render.text()`.
- **CSRF token** on every request that changes data.
- **Uploads**: check the type from the file's content (`finfo`), limit the size,
  give the file a random name, and make sure the upload folder can't run PHP.
- **Check the method**: a `DELETE` done through a `GET` link can be triggered by an `<img>` tag.
