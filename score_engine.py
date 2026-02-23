import sys
import json

# Load data from command line
data = json.loads(sys.argv[1])

math = int(data["math"])
english = int(data["english"])
science = int(data["science"])
social = int(data["social"])

# Base total
total = math + english + science + social

pathways = []

# STEM: all subjects >= 70
if math >= 70 and english >= 70 and science >= 70 and social >= 70:
    pathways.append("STEM Pathway")

# Business & Humanities: all subjects between 45 and 69
elif 45 <= math <= 69 and 45 <= english <= 69 and 45 <= science <= 69 and 45 <= social <= 69:
    pathways.append("Business & Humanities Pathway")

# Technical & Vocational: any subject < 45
else:
    pathways.append("Technical & Vocational Pathway")

# Output result
print(json.dumps({
    "total": total,
    "pathways": pathways
}))
