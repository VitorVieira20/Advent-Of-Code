import networkx as nx
import re

X, Y, Z, RANGE = 0, 1, 2, 3
ORIGIN = (0, 0, 0, 0)


def solve(bots):
    graph = nx.Graph()
    for bot in bots:
        overlaps = [(bot, other) for other in bots if manhattan(bot, other) <= bot[RANGE] + other[RANGE]]
        graph.add_edges_from(overlaps)

    cliques = list(nx.find_cliques(graph))
    cliques_size = [len(c) for c in cliques]

    assert len([s for s in cliques_size if s == max(cliques_size)]) == 1

    clique = max(cliques, key=len)

    surfaces = [manhattan(ORIGIN, bot) - bot[RANGE] for bot in clique]

    return max(surfaces)

def manhattan(a, b):
    (x1, y1, z1, _), (x2, y2, z2, _) = a, b
    return abs(x1 - x2) + abs(y1 - y2) + abs(z1 - z2)

def _parse(lines):
    bots = []
    for line in lines:
        match = re.match(r"pos=<([-+]?\d+),\s*([-+]?\d+),\s*([-+]?\d+)>,\s*r=\s*(\d+)", line)
        if match:
            bots.append((int(match.group(1)), int(match.group(2)), int(match.group(3)), int(match.group(4))))
    return bots


print(solve(_parse(open(r"23/input.txt").readlines())))
