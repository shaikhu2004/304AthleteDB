DROP TABLE Triggers cascade constraints;
DROP TABLE Wins cascade constraints;
DROP TABLE PlaysFor cascade constraints;
DROP TABLE ContractClauses cascade constraints;
DROP TABLE PaymentInstallments cascade constraints;
DROP TABLE EndorsementContracts cascade constraints;
DROP TABLE TeamContracts cascade constraints;
DROP TABLE Contracts cascade constraints;
DROP TABLE Athlete cascade constraints;
DROP TABLE Agents cascade constraints;
DROP TABLE Awards cascade constraints;
DROP TABLE Teams cascade constraints;
DROP TABLE AgencyBranch cascade constraints;
DROP TABLE AwardType cascade constraints;
DROP TABLE SponsoringCompany cascade constraints;

CREATE TABLE AgencyBranch (
    name varchar2(200),
    Office_address varchar2(200),
    PRIMARY KEY (Office_address)
);

CREATE TABLE Teams (
    Team_id int,
    Team_name varchar2(100),
    City varchar2(100),
    PRIMARY KEY (Team_id)
);

CREATE TABLE AwardType (
    Name varchar2(130),
    Award_category varchar2(120),
    PRIMARY KEY (Name)
);

CREATE TABLE SponsoringCompany (
    Name varchar2(100),
    Industry varchar2(100),
    HQ_city varchar2(100),
    PRIMARY KEY (Name, Industry)
);

CREATE TABLE Agents (
    Agent_id int,
    Name varchar2(100),
    Date_of_birth date,
    Office_address varchar2(200) NOT NULL,
    PRIMARY KEY (agent_id),
    FOREIGN KEY (Office_address) REFERENCES AgencyBranch(Office_address) ON DELETE CASCADE
);

CREATE TABLE Awards (
    Name varchar2(100) NOT NULL,
    Year int,
    Prize_amount decimal,
    PRIMARY KEY (Name, Year),
    FOREIGN KEY (Name) REFERENCES AwardType(Name) ON DELETE CASCADE
);

CREATE TABLE Athlete (
    Id int,
    Name varchar2(100),
    Date_of_birth date,
    Current_status varchar2(50),
    Agent_id int NOT NULL,
    PRIMARY KEY (Id),
    FOREIGN KEY (Agent_id) REFERENCES Agents(Agent_id) ON DELETE CASCADE
);

CREATE TABLE Contracts (
    Contract_id int,
    Status varchar2(100),
    Duration_in_days int,
    Guaranteed_amount decimal,
    Signing_date date,
    Athlete_Id int NOT NULL,
    PRIMARY KEY (Contract_id),
    FOREIGN KEY (Athlete_Id) REFERENCES Athlete(Id) ON DELETE CASCADE
);

CREATE TABLE PlaysFor(
    Athlete_Id int,
    Team_id int,
    Starting_date date,
    PRIMARY KEY (Athlete_Id),
    FOREIGN KEY (Athlete_Id) REFERENCES Athlete(Id) ON DELETE CASCADE,
    FOREIGN KEY (Team_id) REFERENCES Teams(Team_id) ON DELETE CASCADE
);

CREATE TABLE Wins(
    Athlete_Id int,
    Award_name varchar2(100),
    Award_year int,
    PRIMARY KEY (Athlete_Id, Award_name, Award_year),
    FOREIGN KEY (Athlete_Id) REFERENCES Athlete(Id) ON DELETE CASCADE,
    FOREIGN KEY (Award_name, Award_year) REFERENCES Awards(Name, Year) ON DELETE CASCADE
);

CREATE TABLE TeamContracts (
    Contract_id int,
    Percentage_of_salary_cap decimal(6, 3),
    Team_id int NOT NULL,
    Date_offered date,
    PRIMARY KEY (Contract_id),
    FOREIGN KEY (Contract_id) REFERENCES Contracts(Contract_id) ON DELETE CASCADE,
    FOREIGN KEY (Team_id) REFERENCES Teams(Team_id) ON DELETE CASCADE
);

CREATE TABLE EndorsementContracts (
    Contract_id int,
    Appearance_count_required int,
    Sponsor_name varchar2(100) NOT NULL,
    Sponsor_industry varchar2(100) NOT NULL,
    Date_offered date,
    PRIMARY KEY (Contract_id),
    FOREIGN KEY (Contract_id) REFERENCES Contracts(Contract_id) ON DELETE CASCADE,
    FOREIGN KEY (Sponsor_name, Sponsor_industry) REFERENCES SponsoringCompany(Name, Industry) ON DELETE CASCADE
);

CREATE TABLE PaymentInstallments (
    Contract_id int,
    Installment_number int,
    Due_date date,
    Amount decimal,
    Currency_type varchar2(100),
    PRIMARY KEY (Contract_id, Installment_number),
    FOREIGN KEY (Contract_id) REFERENCES Contracts(Contract_id) ON DELETE CASCADE
);

CREATE TABLE ContractClauses (
    Clause_id int,
    Clause_type varchar2(100),
    Start_date date,
    Expiration_date date,
    Contract_id int NOT NULL,
    PRIMARY KEY (Clause_id),
    FOREIGN KEY (Contract_id) REFERENCES Contracts(Contract_id) ON DELETE CASCADE
);

CREATE TABLE Triggers(
    Clause_id int,
    Award_name varchar2(100),
    Award_year int,
    PRIMARY KEY (Clause_id, Award_name, Award_year),
    FOREIGN KEY (Clause_id) REFERENCES ContractClauses(Clause_id) ON DELETE CASCADE,
    FOREIGN KEY (Award_name, Award_year) REFERENCES Awards(Name, Year) ON DELETE CASCADE
);

INSERT INTO AgencyBranch(name, Office_address) VALUES ('ABC Sports', '7901 Oakport Street, Suite 4225, Oakland');
INSERT INTO AgencyBranch(name, Office_address) VALUES ('AKA Sports', '101 California Street, Ste 875, San Francisco');
INSERT INTO AgencyBranch(name, Office_address) VALUES ('BE Sports', '4 Embarcadero Center, Suite 1400, San Francisco');
INSERT INTO AgencyBranch(name, Office_address) VALUES ('DMZ', '2290 Diamond Blvd, Ste 100, Concord');
INSERT INTO AgencyBranch(name, Office_address) VALUES ('JMI Sports', '1485 Bayshore Blvd, San Francisco');

INSERT INTO Teams(Team_id, Team_name, City) VALUES (1, 'Vancouver Whitecaps FC', 'Vancouver');
INSERT INTO Teams(Team_id, Team_name, City) VALUES (2, 'Falcons', 'Atlanta');
INSERT INTO Teams(Team_id, Team_name, City) VALUES (3, 'Rooster', 'Paris');
INSERT INTO Teams(Team_id, Team_name, City) VALUES (4, 'Sharks', 'Seattle');
INSERT INTO Teams(Team_id, Team_name, City) VALUES (5, 'Lions', 'Chicago');

INSERT INTO AwardType(Name, Award_category) VALUES ('Ballon d''Or', 'Performance');
INSERT INTO AwardType(Name, Award_category) VALUES ('FIFA Fair Play', 'Sportsmanship');
INSERT INTO AwardType(Name, Award_category) VALUES ('Rookie of the Year', 'Newcomer');
INSERT INTO AwardType(Name, Award_category) VALUES ('Golden Boot', 'Performance');
INSERT INTO AwardType(Name, Award_category) VALUES ('Larry O''Brien Championship', 'Team Achievement');
INSERT INTO AwardType(Name, Award_category) VALUES ('Player of the Year', 'Performance');

INSERT INTO SponsoringCompany(Name, Industry, HQ_city) VALUES ('Nike', 'Apparel', 'Beaverton');
INSERT INTO SponsoringCompany(Name, Industry, HQ_city) VALUES ('Adidas', 'Apparel', 'Herzogenaurach');
INSERT INTO SponsoringCompany(Name, Industry, HQ_city) VALUES ('Gatorade', 'Beverage', 'Chicago');
INSERT INTO SponsoringCompany(Name, Industry, HQ_city) VALUES ('Red Bull', 'Beverage', 'Fuschl');
INSERT INTO SponsoringCompany(Name, Industry, HQ_city) VALUES ('Under Armour', 'Apparel', 'Baltimore');

INSERT INTO Agents(Agent_id, Name, Date_of_Birth, Office_address) VALUES (123, 'Josh Ticknor', TO_DATE('1998-04-11', 'YYYY-MM-DD'), '7901 Oakport Street, Suite 4225, Oakland');
INSERT INTO Agents(Agent_id, Name, Date_of_Birth, Office_address) VALUES (124, 'James Mac', TO_DATE('1996-10-24', 'YYYY-MM-DD'), '7901 Oakport Street, Suite 4225, Oakland');
INSERT INTO Agents(Agent_id, Name, Date_of_Birth, Office_address) VALUES (125, 'Jack Chen', TO_DATE('2000-05-10', 'YYYY-MM-DD'), '4 Embarcadero Center, Suite 1400, San Francisco');
INSERT INTO Agents(Agent_id, Name, Date_of_Birth, Office_address) VALUES (126, 'Grace Ng', TO_DATE('1992-10-05', 'YYYY-MM-DD'), '2290 Diamond Blvd, Ste 100, Concord');
INSERT INTO Agents(Agent_id, Name, Date_of_Birth, Office_address) VALUES (127, 'Andrew Ng', TO_DATE('2002-10-10', 'YYYY-MM-DD'), '1485 Bayshore Blvd, San Francisco');

INSERT INTO Awards(Name, Year, Prize_amount) VALUES ('Ballon d''Or', 2023, 0);
INSERT INTO Awards(Name, Year, Prize_amount) VALUES ('FIFA Fair Play', 2024, 50000);
INSERT INTO Awards(Name, Year, Prize_amount) VALUES ('Rookie of the Year', 2025, 0);
INSERT INTO Awards(Name, Year, Prize_amount) VALUES ('Rookie of the Year', 2024, 0);
INSERT INTO Awards(Name, Year, Prize_amount) VALUES ('Golden Boot', 2023, 30000);
INSERT INTO Awards(Name, Year, Prize_amount) VALUES ('Larry O''Brien Championship', 2025, 500000);
INSERT INTO Awards(Name, Year, Prize_amount) VALUES ('Player of the Year', 2021, 0);
INSERT INTO Awards(Name, Year, Prize_amount) VALUES ('Ballon d''Or', 2019, 0);
INSERT INTO Awards(Name, Year, Prize_amount) VALUES ('Golden Boot', 2019, 30000);
INSERT INTO Awards(Name, Year, Prize_amount) VALUES ('Player of the Year', 2019, 0);
INSERT INTO Awards(Name, Year, Prize_amount) VALUES ('Ballon d''Or', 2018, 0);
INSERT INTO Awards(Name, Year, Prize_amount) VALUES ('Golden Boot', 2018, 30000);
INSERT INTO Awards(Name, Year, Prize_amount) VALUES ('Player of the Year', 2018, 0);
INSERT INTO Awards(Name, Year, Prize_amount) VALUES ('Larry O''Brien Championship', 2016, 500000);
INSERT INTO Awards(Name, Year, Prize_amount) VALUES ('Larry O''Brien Championship', 2017, 500000);

INSERT INTO Athlete(Id, Name, Date_of_Birth, Current_status, Agent_id) VALUES (101, 'Marcus Young', TO_DATE('1995-07-21', 'YYYY-MM-DD'), 'Active', 123);
INSERT INTO Athlete(Id, Name, Date_of_Birth, Current_status, Agent_id) VALUES (102, 'Jamal Bryant', TO_DATE('1997-02-05', 'YYYY-MM-DD'), 'Injured', 123);
INSERT INTO Athlete(Id, Name, Date_of_Birth, Current_status, Agent_id) VALUES (103, 'Noah Johnson', TO_DATE('1994-04-20', 'YYYY-MM-DD'), 'Active', 125);
INSERT INTO Athlete(Id, Name, Date_of_Birth, Current_status, Agent_id) VALUES (104, 'David Great', TO_DATE('1985-10-12', 'YYYY-MM-DD'), 'Retired', 126);
INSERT INTO Athlete(Id, Name, Date_of_Birth, Current_status, Agent_id) VALUES (105, 'Ethan Chen', TO_DATE('2000-05-13', 'YYYY-MM-DD'), 'Active', 126);
INSERT INTO Athlete(Id, Name, Date_of_Birth, Current_status, Agent_id) VALUES (106, 'Bryan Chen', TO_DATE('2001-05-15', 'YYYY-MM-DD'), 'Active', 127);
INSERT INTO Athlete(Id, Name, Date_of_birth, Current_status, Agent_id) VALUES (113, 'Carlos Vega', TO_DATE('1987-06-14', 'YYYY-MM-DD'), 'Retired', 124);
INSERT INTO Athlete(Id, Name, Date_of_birth, Current_status, Agent_id) VALUES (114, 'Theo Kante', TO_DATE('1985-09-08', 'YYYY-MM-DD'), 'Retired', 125);
INSERT INTO Athlete(Id, Name, Date_of_birth, Current_status, Agent_id) VALUES (115, 'Derrick Stone', TO_DATE('1984-03-02', 'YYYY-MM-DD'), 'Retired', 124);
INSERT INTO Athlete(Id, Name, Date_of_birth, Current_status, Agent_id) VALUES (116, 'Isaiah Grant', TO_DATE('1986-11-30', 'YYYY-MM-DD'), 'Retired', 126);

INSERT INTO Contracts(Contract_id, Status, Duration_in_days, Guaranteed_amount, Signing_date, Athlete_Id) VALUES (201, 'Active', 1095, 1500000, TO_DATE('2023-07-01', 'YYYY-MM-DD'), 101);
INSERT INTO Contracts(Contract_id, Status, Duration_in_days, Guaranteed_amount, Signing_date, Athlete_Id) VALUES (202, 'Expired', 730, 800000, TO_DATE('2020-06-01', 'YYYY-MM-DD'), 104);
INSERT INTO Contracts(Contract_id, Status, Duration_in_days, Guaranteed_amount, Signing_date, Athlete_Id) VALUES (203, 'Active', 1460, 200000, TO_DATE('2023-08-15', 'YYYY-MM-DD'), 102);
INSERT INTO Contracts(Contract_id, Status, Duration_in_days, Guaranteed_amount, Signing_date, Athlete_Id) VALUES (204, 'Active', 1000, 1500000, TO_DATE('2023-07-01', 'YYYY-MM-DD'), 103);
INSERT INTO Contracts(Contract_id, Status, Duration_in_days, Guaranteed_amount, Signing_date, Athlete_Id) VALUES (205, 'Active', 400, 500000, TO_DATE('2024-07-01', 'YYYY-MM-DD'), 105);
INSERT INTO Contracts(Contract_id, Status, Duration_in_days, Guaranteed_amount, Signing_date, Athlete_Id) VALUES (206, 'Active', 600, 800000, TO_DATE('2024-09-05', 'YYYY-MM-DD'), 106);
INSERT INTO Contracts(Contract_id, Status, Duration_in_days, Guaranteed_amount, Signing_date, Athlete_Id) VALUES (401, 'Active', 365, 300000, TO_DATE('2024-09-01', 'YYYY-MM-DD'), 101);
INSERT INTO Contracts(Contract_id, Status, Duration_in_days, Guaranteed_amount, Signing_date, Athlete_Id) VALUES (402, 'Active', 540, 250000, TO_DATE('2024-02-15', 'YYYY-MM-DD'), 102);
INSERT INTO Contracts(Contract_id, Status, Duration_in_days, Guaranteed_amount, Signing_date, Athlete_Id) VALUES (403, 'Active', 720, 400000, TO_DATE('2023-11-25', 'YYYY-MM-DD'), 103);
INSERT INTO Contracts(Contract_id, Status, Duration_in_days, Guaranteed_amount, Signing_date, Athlete_Id) VALUES (404, 'Active', 365, 200000, TO_DATE('2024-08-05', 'YYYY-MM-DD'), 105);
INSERT INTO Contracts(Contract_id, Status, Duration_in_days, Guaranteed_amount, Signing_date, Athlete_Id) VALUES (405, 'Active', 480, 250000, TO_DATE('2024-09-15', 'YYYY-MM-DD'), 106);
INSERT INTO Contracts(Contract_id, Status, Duration_in_days, Guaranteed_amount, Signing_date, Athlete_Id) VALUES (406, 'Expired', 1095, 1200000, TO_DATE('2015-07-01', 'YYYY-MM-DD'), 115);
INSERT INTO Contracts(Contract_id, Status, Duration_in_days, Guaranteed_amount, Signing_date, Athlete_Id) VALUES (407, 'Expired', 800, 950000, TO_DATE('2016-03-12', 'YYYY-MM-DD'), 116);

INSERT INTO PlaysFor(Athlete_Id, Team_id, Starting_date) VALUES (101, 1, TO_DATE('2023-07-01', 'YYYY-MM-DD'));
INSERT INTO PlaysFor(Athlete_Id, Team_id, Starting_date) VALUES (102, 2, TO_DATE('2023-08-15', 'YYYY-MM-DD'));
INSERT INTO PlaysFor(Athlete_Id, Team_id, Starting_date) VALUES (103, 2, TO_DATE('2023-07-01', 'YYYY-MM-DD'));
INSERT INTO PlaysFor(Athlete_Id, Team_id, Starting_date) VALUES (105, 3, TO_DATE('2024-07-01', 'YYYY-MM-DD'));
INSERT INTO PlaysFor(Athlete_Id, Team_id, Starting_date) VALUES (106, 4, TO_DATE('2024-09-05', 'YYYY-MM-DD'));
INSERT INTO PlaysFor(Athlete_Id, Team_id, Starting_date) VALUES (115, 5, TO_DATE('2015-07-01', 'YYYY-MM-DD'));
INSERT INTO PlaysFor(Athlete_Id, Team_id, Starting_date) VALUES (116, 5, TO_DATE('2016-03-12', 'YYYY-MM-DD'));

INSERT INTO Wins(Athlete_Id, Award_name, Award_year) VALUES (101, 'Ballon d''Or', 2023);
INSERT INTO Wins(Athlete_Id, Award_name, Award_year) VALUES (101, 'FIFA Fair Play', 2024);
INSERT INTO Wins(Athlete_Id, Award_name, Award_year) VALUES (105, 'Rookie of the Year', 2025);
INSERT INTO Wins(Athlete_Id, Award_name, Award_year) VALUES (105, 'Larry O''Brien Championship', 2025);
INSERT INTO Wins(Athlete_Id, Award_name, Award_year) VALUES (103, 'Golden Boot', 2023);
INSERT INTO Wins(Athlete_Id, Award_name, Award_year) VALUES (113, 'Ballon d''Or', 2019);
INSERT INTO Wins(Athlete_Id, Award_name, Award_year) VALUES (113, 'Golden Boot', 2019);
INSERT INTO Wins(Athlete_Id, Award_name, Award_year) VALUES (113, 'Player of the Year', 2019);
INSERT INTO Wins(Athlete_Id, Award_name, Award_year) VALUES (114, 'Ballon d''Or', 2018);
INSERT INTO Wins(Athlete_Id, Award_name, Award_year) VALUES (114, 'Golden Boot', 2018);
INSERT INTO Wins(Athlete_Id, Award_name, Award_year) VALUES (114, 'Player of the Year', 2018);
INSERT INTO Wins(Athlete_Id, Award_name, Award_year) VALUES (115, 'Larry O''Brien Championship', 2016);
INSERT INTO Wins(Athlete_Id, Award_name, Award_year) VALUES (116, 'Larry O''Brien Championship', 2017);

INSERT INTO TeamContracts(Contract_id, Percentage_of_salary_cap, Team_id, date_offered) VALUES (201, 0.25, 1, TO_DATE('2023-06-25', 'YYYY-MM-DD'));
INSERT INTO TeamContracts(Contract_id, Percentage_of_salary_cap, Team_id, date_offered) VALUES (202, 0.18, 2, TO_DATE('2020-05-20', 'YYYY-MM-DD'));
INSERT INTO TeamContracts(Contract_id, Percentage_of_salary_cap, Team_id, date_offered) VALUES (203, 0.3, 2, TO_DATE('2023-08-05', 'YYYY-MM-DD'));
INSERT INTO TeamContracts(Contract_id, Percentage_of_salary_cap, Team_id, date_offered) VALUES (204, 0.1, 2, TO_DATE('2023-06-20', 'YYYY-MM-DD'));
INSERT INTO TeamContracts(Contract_id, Percentage_of_salary_cap, Team_id, date_offered) VALUES (205, 0.22, 3, TO_DATE('2024-06-15', 'YYYY-MM-DD'));
INSERT INTO TeamContracts(Contract_id, Percentage_of_salary_cap, Team_id, date_offered) VALUES (206, 0.15, 4, TO_DATE('2024-09-01', 'YYYY-MM-DD'));
INSERT INTO TeamContracts(Contract_id, Percentage_of_salary_cap, Team_id, date_offered) VALUES (406, 0.22, 5, TO_DATE('2015-06-15', 'YYYY-MM-DD'));
INSERT INTO TeamContracts(Contract_id, Percentage_of_salary_cap, Team_id, date_offered) VALUES (407, 0.19, 5, TO_DATE('2016-03-01', 'YYYY-MM-DD'));

INSERT INTO EndorsementContracts(Contract_id, Appearance_count_required, Sponsor_name, Sponsor_industry, Date_offered) VALUES (401, 8, 'Nike', 'Apparel', TO_DATE('2024-08-15', 'YYYY-MM-DD'));
INSERT INTO EndorsementContracts(Contract_id, Appearance_count_required, Sponsor_name, Sponsor_industry, Date_offered) VALUES (402, 10, 'Adidas', 'Apparel', TO_DATE('2024-02-10', 'YYYY-MM-DD'));
INSERT INTO EndorsementContracts(Contract_id, Appearance_count_required, Sponsor_name, Sponsor_industry, Date_offered) VALUES (403, 5, 'Gatorade', 'Beverage', TO_DATE('2023-11-15', 'YYYY-MM-DD'));
INSERT INTO EndorsementContracts(Contract_id, Appearance_count_required, Sponsor_name, Sponsor_industry, Date_offered) VALUES (404, 8, 'Red Bull', 'Beverage', TO_DATE('2024-08-01', 'YYYY-MM-DD'));
INSERT INTO EndorsementContracts(Contract_id, Appearance_count_required, Sponsor_name, Sponsor_industry, Date_offered) VALUES (405, 12, 'Under Armour', 'Apparel', TO_DATE('2024-09-05', 'YYYY-MM-DD'));

INSERT INTO PaymentInstallments(Contract_id, Installment_number, Due_date, Amount, Currency_type) VALUES (201, 1, TO_DATE('2024-07-01', 'YYYY-MM-DD'), 500000, 'USD');
INSERT INTO PaymentInstallments(Contract_id, Installment_number, Due_date, Amount, Currency_type) VALUES (201, 2, TO_DATE('2025-07-01', 'YYYY-MM-DD'), 500000, 'USD');
INSERT INTO PaymentInstallments(Contract_id, Installment_number, Due_date, Amount, Currency_type) VALUES (201, 3, TO_DATE('2026-06-30', 'YYYY-MM-DD'), 500000, 'USD');
INSERT INTO PaymentInstallments(Contract_id, Installment_number, Due_date, Amount, Currency_type) VALUES (202, 1, TO_DATE('2020-12-01', 'YYYY-MM-DD'), 200000, 'USD');
INSERT INTO PaymentInstallments(Contract_id, Installment_number, Due_date, Amount, Currency_type) VALUES (202, 2, TO_DATE('2021-06-01', 'YYYY-MM-DD'), 200000, 'USD');
INSERT INTO PaymentInstallments(Contract_id, Installment_number, Due_date, Amount, Currency_type) VALUES (202, 3, TO_DATE('2021-12-01', 'YYYY-MM-DD'), 200000, 'USD');
INSERT INTO PaymentInstallments(Contract_id, Installment_number, Due_date, Amount, Currency_type) VALUES (202, 4, TO_DATE('2022-05-31', 'YYYY-MM-DD'), 200000, 'USD');

INSERT INTO ContractClauses(Clause_id, Clause_type, Start_date, Expiration_date, Contract_id) VALUES (301, 'No-trade', TO_DATE('2023-07-01', 'YYYY-MM-DD'), TO_DATE('2026-06-30', 'YYYY-MM-DD'), 201);
INSERT INTO ContractClauses(Clause_id, Clause_type, Start_date, Expiration_date, Contract_id) VALUES (302, 'Injury Protection', TO_DATE('2023-07-01', 'YYYY-MM-DD'), TO_DATE('2026-06-30', 'YYYY-MM-DD'), 201);
INSERT INTO ContractClauses(Clause_id, Clause_type, Start_date, Expiration_date, Contract_id) VALUES (303, 'Performance Bonus', TO_DATE('2023-07-01', 'YYYY-MM-DD'), TO_DATE('2026-06-30', 'YYYY-MM-DD'), 201);
INSERT INTO ContractClauses(Clause_id, Clause_type, Start_date, Expiration_date, Contract_id) VALUES (304, 'MVP Bonus', TO_DATE('2023-07-01', 'YYYY-MM-DD'), TO_DATE('2026-06-30', 'YYYY-MM-DD'), 201);
INSERT INTO ContractClauses(Clause_id, Clause_type, Start_date, Expiration_date, Contract_id) VALUES (305, 'Performance Bonus', TO_DATE('2023-07-01', 'YYYY-MM-DD'), TO_DATE('2026-03-27', 'YYYY-MM-DD'), 204);
INSERT INTO ContractClauses(Clause_id, Clause_type, Start_date, Expiration_date, Contract_id) VALUES (306, 'Winning Bonus', TO_DATE('2023-08-15', 'YYYY-MM-DD'), TO_DATE('2027-08-14', 'YYYY-MM-DD'), 203);
INSERT INTO ContractClauses(Clause_id, Clause_type, Start_date, Expiration_date, Contract_id) VALUES (307, 'Winning Bonus', TO_DATE('2024-07-01', 'YYYY-MM-DD'), TO_DATE('2025-08-05', 'YYYY-MM-DD'), 205);
INSERT INTO ContractClauses(Clause_id, Clause_type, Start_date, Expiration_date, Contract_id) VALUES (308, 'Performance Bonus', TO_DATE('2020-06-01', 'YYYY-MM-DD'), TO_DATE('2022-05-31', 'YYYY-MM-DD'), 202);

INSERT INTO Triggers(Clause_id, Award_name, Award_year) VALUES (305, 'Golden Boot', 2023);
INSERT INTO Triggers(Clause_id, Award_name, Award_year) VALUES (304, 'Ballon d''Or', 2023);
INSERT INTO Triggers(Clause_id, Award_name, Award_year) VALUES (307, 'Rookie of the Year', 2025);
INSERT INTO Triggers(Clause_id, Award_name, Award_year) VALUES (307, 'Larry O''Brien Championship', 2025);
INSERT INTO Triggers(Clause_id, Award_name, Award_year) VALUES (308, 'Player of the Year', 2021);
