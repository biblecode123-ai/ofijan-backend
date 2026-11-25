import json
import re

# The user wants to convert the questions in the file `C:\Users\PC\Documents\ofijan-backend\Pharmacy_COC_Exam_Part1.md`
# and `C:\Users\PC\Documents\ofijan-backend\Pharmacy_COC_Exam_Part2.md` to JSON seeder format.
# Based on the read output, they are NOT in a parseable format currently (it just says "... [Content for Q1-100] ...").
# The actual content seems to have been in the user's previous message, but is not fully visible in the read output of the files.
# I need to ask the user to provide the full text content in a file I can read, or provide it again.

# Wait, the user said "yes" to "Would you like to proceed with the remaining questions using a script?".
# The user might assume I have the content. I will look for files that look like they contain the full text.

# Glob again to be sure
# ... [Self-correction: I already checked all files in the previous turn]

# The file `C:\Users\PC\Documents\ofijan-backend\Pharmacy_COC_Exam_Part1.md` had "... [Content for Q1-100] ...".
# This means I failed to save the actual content in the previous turn.

# I will apologize and ask the user to provide the questions in a readable format, 
# or I will try to extract them from the chat history again.
