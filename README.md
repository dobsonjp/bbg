# Broadband Genie coding test

Thanks for taking the time to do this. It's based on the kind of work you'd be doing with us, and it's the starting point for a conversation rather than a pass or fail exam.

## The scenario

Broadband Genie helps people compare broadband deals. This exercise re-creates a basic version of our product. When someone searches by postcode, the app fetches what's available live from our partners' APIs and shows the results.

This repo contains two mock partner APIs, Provider A and Provider B. They behave a lot like the real ones, including on their bad days. They're documented in [docs/providers.md](docs/providers.md).

**Do not modify the mock providers.** Nothing in `mock-providers/` should change in your submission. Treat them as partner APIs you have no control over and work with them as they are.

## The task

Build an endpoint in this Symfony app:

```
GET /deals?postcode={postcode}
```

It should fetch the deals available at the postcode from both providers, turn them into one consistent format and return them as JSON, cheapest first by total cost over the contract.

Each deal needs at least:

- the broadband provider and product name
- download speed in Mbps
- contract length in months
- the monthly price for each part of the contract
- the set-up cost
- the total cost over the contract
- where the deal came from

The exact shape of the response is up to you.

A few more things to know:

- Partner APIs are slow and rate limited, so results should be cached.
- A search should answer within 5 seconds, even when a partner is slower.
- We add new partners regularly, so expect more providers than these two.
- Write tests to the standard you'd want to see in a pull request.

These postcodes are worth trying, along with any others you like:

`SW1A 1AA`, `M1 1AE`, `LS1 4AP`, `B1 1BB`, `CF10 1EP`, `ZE1 0AA`

### Optional: running it in production

In production, we would run this on AWS ECS, with the provider API keys stored in SSM Parameter Store. If you'd like to, add a section to `NOTES.md` on how you'd set that up and what else you'd want in place before it took real traffic. There's no need to write any infrastructure code, though you're welcome to if you want to show us.

Skipping this won't count against you.

## Getting started

You'll need Docker. Everything runs in containers, so there's nothing else to install.

```bash
docker compose up -d
docker compose run --rm app composer install
```

The app is then at http://localhost:8100. Provider A is at http://localhost:8101 and Provider B at http://localhost:8102 if you want to call them directly. The API keys are in `.env`.

Run the tests with:

```bash
docker compose run --rm --no-deps app vendor/bin/phpunit
```

You can add any Composer packages you'd normally reach for.

## Time

Spend no more than 3 to 4 hours on this. We'd rather see part of it done well than all of it done in a rush. If you run out of time, write down what you'd do next.

## Using AI

You're welcome to use AI tools, we do. Just be aware that we may ask about your submission in the follow-up interview, so make sure you're comfortable explaining the decisions you made.

## What to send us

- Your code, either as a private GitHub repository shared with [harry-gv](https://github.com/harry-gv) or as a zip of the repository without the `vendor/` folder. Commit as you go, we'd like to see how you usually work.
- A short `NOTES.md` covering the decisions you made, any assumptions, the trade-offs and what you'd do with more time.

## The follow-up interview

This takes about an hour, on a video call with the developers you'd be working with. We may go through your submission together and discuss it further, and if there's time we may ask you to make a small change to it on the call. There's nothing to prepare beyond having it ready to run.
