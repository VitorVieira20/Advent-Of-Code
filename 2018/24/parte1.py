import re
from copy import deepcopy
from enum import IntEnum
from itertools import count


class Faction(IntEnum):
    Immune = 0
    Infect = 1

    def opposite(self):
        return Faction(1 if self == 0 else 0)

    def __repr__(self):
        return self.name


class Group():
    def __init__(self, id, faction, units, hp, ap, iv, element, immune, weak):
        self.id = id
        self.faction = faction
        self.units = units
        self.hp = hp
        self.ap = ap
        self.iv = iv
        self.element = element
        self.weak = weak or []
        self.immune = immune or []

    @property
    def ep(self):
        return self.units * self.ap

    def vulnerability(self, other):
        if other.element in self.immune:
            return 0
        elif other.element in self.weak:
            return 2 * other.ep
        return other.ep

    def attack(self, other):
        damage = other.vulnerability(self)
        kills = min(other.units, damage // other.hp)
        other.units -= kills

        return kills

    def __str__(self):
        return "{} Group {}".format(repr(self.faction), self.id)

    def __repr__(self):
        return "Group({} x {}, {} HP, {} {} AP, {} EP, {} IV, {} immune, {} weak)".format(
            repr(self.faction), self.units, self.hp, self.ap, self.element, self.ep, self.iv, self.immune, self.weak
        )

    @staticmethod
    def from_string(string, faction, id):
        regex = r"(\d+) units each with (\d+) hit points(?: \((.*?)\))? with an attack that does (\d+) (\w+) damage at initiative (\d+)"
        match = re.match(regex, string)

        if not match:
            raise ValueError(f"Não foi possível interpretar a string: {string}")

        units, hp, props, ap, element, iv = match.groups()
        units = int(units)
        hp = int(hp)
        ap = int(ap)
        iv = int(iv)

        immune, weak = [], []

        if props:
            imm_regex = r"immune to ([\w, ]+)"
            weak_regex = r"weak to ([\w, ]+)"

            immune_match = re.search(imm_regex, props)
            if immune_match:
                immune = immune_match.group(1).split(", ")

            weak_match = re.search(weak_regex, props)
            if weak_match:
                weak = weak_match.group(1).split(", ")

        return Group(id, faction, units, hp, ap, iv, element, immune, weak)


class Game():
    def __init__(self, immune, infect):
        self.groups = [immune, infect]

    def optimize(self):
        factory = deepcopy(self.groups)
        for boost in count():
            self.groups = deepcopy(factory)

            winner, score = self.play(boost)
            if winner == Faction.Immune:
                return winner, score

    def play(self, boost=0):
        for group in self.groups[Faction.Immune]:
            group.ap += boost

        while all([any(g) for g in self.groups]):
            groups = self.groups[Faction.Immune] + self.groups[Faction.Infect]
            groups = sorted(groups, key=lambda g: (-g.ep, -g.iv))

            taken = set()
            targets = [self.select_target(group, taken) for group in groups]

            if not any(targets):
                return None, 0

            fights = zip(groups, targets)
            fights = sorted(fights, key=lambda tup: -tup[0].iv)

            any_kills = False
            for group, target in fights:
                if target:
                    any_kills |= group.attack(target) > 0

                    if target.units == 0:
                        self.groups[target.faction].remove(target)

            if not any_kills:
                return None, 0

        winner = Faction.Immune if len(self.groups[Faction.Immune]) > 0 else Faction.Infect
        score = sum([g.units for g in self.groups[winner]])

        return winner, score

    def select_target(self, group, taken):
        enemies = list(set(self.groups[group.faction.opposite()]) - taken)
        enemies = sorted(enemies, key=lambda g: (-g.vulnerability(group), -g.ep, -g.iv))

        if len(enemies) > 0 and enemies[0].vulnerability(group) > 0:
            taken.add(enemies[0])
            return enemies[0]

    @staticmethod
    def from_string(lines):
        immune, infect, i = [], [], 1

        while lines[i].strip() != '':
            immune.append(Group.from_string(lines[i], Faction.Immune, i))
            i += 1
        i += 2

        off = i - 1
        while i < len(lines):
            infect.append(Group.from_string(lines[i], Faction.Infect, i - off))
            i += 1

        return Game(immune, infect)


if __name__ == "__main__":
    with open(r"24/input.txt") as file:
        lines = file.readlines()

    print(Game.from_string(lines).play())
    print(Game.from_string(lines).optimize())
