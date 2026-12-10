# Test cases
| No. | Test | Expected result |
|---|---|---|
| 1 | Open home page | Home page is displayed |
| 2 | Register valid user | Account is created |
| 3 | Register duplicate email | Error is displayed |
| 4 | Login valid user | Dashboard opens |
| 5 | Login wrong password | Error is displayed |
| 6 | User opens create team | Access denied |
| 7 | Admin creates team | Team is saved |
| 8 | Admin edits team | Team is updated |
| 9 | Admin deletes unused team | Team is deleted |
| 10 | Admin creates league | League is saved |
| 11 | Admin schedules match | Match is saved |
| 12 | Admin updates score | Score is updated |
| 13 | Select same home and away team | Validation error |
| 14 | Fetch match results | JSON results are displayed |
| 15 | Call API while logged out | HTTP 401 returned |
