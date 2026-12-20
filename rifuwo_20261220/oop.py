


class phone():
    def __init__(self, brand, color, type, price: int):
        self.brand = brand
        self.color = color 
        self.type = type
        self.price = price 

    def switchOn(self): 
        print("Phone is switched on")

    def camera(self): 
        print("This phone is taking pictures")

    def charge(self):
        print("This phone is charging")


phone1 = phone('Sumsang', 'Maroon', 'Phone', 14000)
phone2 = phone('Apple', 'Silver', 'Macbook', 200000)
phone3 = phone(' Honor','black','tablet', 6000)

print(phone3.color)