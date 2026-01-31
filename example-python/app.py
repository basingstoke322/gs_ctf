from flask import request, render_template_string, Flask, render_template
import sqlite3

app = Flask('Birthdays')

@app.get("/")
def hello():
    return render_template("index.html")

@app.route("/search")
def search():
    value = request.args.get("value")
    if value is not None:
        con = sqlite3.connect("tutorial.db")
        cur = con.cursor()
        #fix sqli
        safe_value = value
        bad_sym = ["'", "\""]
        for sym in bad_sym:
            safe_value = safe_value.replace(sym, "")

        cur.execute("select * from birthdays where name like '%" + safe_value + "%'")
        data = cur.fetchall()
        con.close()
        if len(data) > 0:
            a = ''            
            for i in data:
                a += "<p>date: "+ i[1] + ", name: " + i[0]+"</p>"
            app.logger.info(a)
            return render_template_string(a)
    return render_template("search.html")

@app.route("/add")
def add():
    name = request.args.get("name")
    date = request.args.get("date")
    if name is not None and date is not None:
        con = sqlite3.connect("tutorial.db")
        cur = con.cursor()

        #fix ssti
        safe_name = name
        bad_sym = ["'", "\"", "{{", "}}"]
        for sym in bad_sym:
            safe_name = safe_name.replace(sym, "")

        cur.execute(f"insert into birthdays(name,date) values('{safe_name}', '{date}')")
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