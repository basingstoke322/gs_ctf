# Use a specific version of Python as the base image
FROM python:3.12-slim

# Set the working directory inside the container
WORKDIR /app

# Copy the requirements file and install dependencies
COPY requirements.txt .
RUN pip install -r requirements.txt

# Copy the rest of the application files to the container
COPY app.py .

# Command to run the application when the container starts
CMD ["python", "app.py"]