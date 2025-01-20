def solve(needle):
    needle = [int(d) for d in str(needle)]

    recipes = [3, 7]
    elf0, elf1 = 0, 1

    h = 0

    while True:
        combine(recipes, elf0, elf1)
        elf0, elf1 = pick(recipes, elf0, elf1)

        i, h = sequential_find(recipes, needle, h)
        if i != -1:
            return i


def combine(recipes, elf0, elf1):
    recipe_sum = recipes[elf0] + recipes[elf1]
    if recipe_sum >= 10:
        recipes.append(1)
    recipes.append(recipe_sum % 10)


def pick(recipes, elf0, elf1):
    elf0 = (elf0 + 1 + recipes[elf0]) % len(recipes)
    elf1 = (elf1 + 1 + recipes[elf1]) % len(recipes)
    return elf0, elf1


def sequential_find(haystack, needle, h=0):
    while len(haystack) - h >= len(needle):
        try:
            h = haystack.index(needle[0], h)
        except ValueError:
            return -1, len(haystack) - 1

        for i in range(1, len(needle)):
            if h + i >= len(haystack) or haystack[h + i] != needle[i]:
                h += 1
                break
        else:
            return h, None

    return -1, h - 1

print(solve('633601'))