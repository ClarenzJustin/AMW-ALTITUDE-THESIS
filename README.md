Altitude Beta 

php

push on db
ALTER TABLE car_owner_credentials MODIFY Phone_Number VARCHAR(15);

-- Modify Phone_Number in mechanic_credentials
ALTER TABLE mechanic_credentials MODIFY Phone_Number VARCHAR(15);