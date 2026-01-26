from flask import request, render_template_string, Flask, render_template
import sqlite3

app = Flask('Birthdays')

@app.get("/")
def hello():
    a = 0
    name = request.args.get("name", "world")
    return render_template_string("Hello " + name)

@app.route("/search")
def search():
    value = request.args.get("value")
    if value is not None:
        con = sqlite3.connect("tutorial.db")
        cur = con.cursor()
        app.logger.info("select * from birthdays where name like '%" + value + "%'")
        cur.execute("select * from birthdays where name like '%" + value + "%'")
        data = cur.fetchall()
        con.close()
        if len(data) > 0:
            a = ''            
            for i in data:
                a += (f"<p>date: {i[1]}, name: {render_template_string(i[0])}</p>")
            return a
    return render_template("search.html")

@app.route("/add")
def add():
    name = request.args.get("name")
    date = request.args.get("date")
    if name is not None and date is not None:
        con = sqlite3.connect("tutorial.db")
        cur = con.cursor()
        cur.execute(f"insert into birthdays(name,date) values('{name}', '{date}')")
        con.commit()
        con.close()
    return render_template("add.html")

if __name__ == "__main__":
    con = sqlite3.connect("tutorial.db")
    cur = con.cursor()
    cur.execute("create table if not exists birthdays(name,date)")
    con.commit()
    con.close()
    app.run(host='0.0.0.0', port=5000, debug=True)