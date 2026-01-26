from flask import request, render_template_string, Flask, render_template

app = Flask('Birthdays')

@app.get("/")
def hello():
    a = 0
    name = request.args.get("name", "world")
    return render_template_string("Hello " + name)

@app.route("/search")
def search(value=None):
    return render_template("search.html", value=value)

app.run(host='0.0.0.0', port=5000)