import math
 
def f(x):
    return 1 / x
 
def riemann_kiri(a, b, n):
    h = (b - a) / n
    jumlah = 0
    for i in range(n):
        x = a + i * h
        jumlah += f(x)
    return h * jumlah
 
def trapesium_gabungan(a, b, n):
    h = (b - a) / n
    jumlah = 0.5 * f(a) + 0.5 * f(b)
    for i in range(1, n):
        x = a + i * h
        jumlah += f(x)
    return h * jumlah
 
a, b = 1, 2
nilai_eksak = math.log(2)
 
for n in [4, 8, 16, 32, 64, 128]:
    R = riemann_kiri(a, b, n)
    T = trapesium_gabungan(a, b, n)
    print(n, (b-a)/n, R, abs(R-nilai_eksak), T, abs(T-nilai_eksak))
